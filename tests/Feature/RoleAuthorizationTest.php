<?php

namespace Tests\Feature;

use App\Models\EwasteCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    public function test_guests_are_redirected_to_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/seller/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/customer/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Administrative Overview');
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::where('role', 'customer')->first();
        $response = $this->actingAs($customer)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_seller_cannot_access_admin_dashboard(): void
    {
        $seller = User::where('role', 'seller')->first();
        $response = $this->actingAs($seller)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_seller_can_access_seller_dashboard(): void
    {
        $seller = User::where('role', 'seller')->first();
        $response = $this->actingAs($seller)->get('/seller/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Collection Partner Operations');
    }

    public function test_customer_can_access_customer_dashboard(): void
    {
        $customer = User::where('role', 'customer')->first();
        $response = $this->actingAs($customer)->get('/customer/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Generator Dashboard');
    }

    public function test_customer_can_create_pickup_request(): void
    {
        $customer = User::where('role', 'customer')->first();
        $category = EwasteCategory::first();

        $response = $this->actingAs($customer)->postJson('/api/v1/customer/requests', [
            'pickup_address' => '123 Tech Park',
            'pickup_city' => 'Mumbai',
            'pickup_postal_code' => '400001',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time_slot' => '09:00 - 12:00',
            'items' => [
                [
                    'category_uuid' => $category->uuid,
                    'item_name' => 'Dell Latitude Laptop',
                    'quantity' => 1,
                    'condition' => 'repairable',
                ],
            ],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('pickup_requests', [
            'user_id' => $customer->id,
            'pickup_address' => '123 Tech Park',
            'current_status' => 'submitted',
        ]);
    }

    public function test_customer_can_cancel_submitted_request(): void
    {
        $customer = User::where('role', 'customer')->first();
        $request = \App\Models\PickupRequest::where('user_id', $customer->id)
            ->whereIn('current_status', ['submitted', 'under_review'])
            ->first();

        if ($request) {
            $response = $this->actingAs($customer)->postJson("/api/v1/customer/requests/{$request->uuid}/cancel");
            $response->assertStatus(200);
            $this->assertDatabaseHas('pickup_requests', [
                'id' => $request->id,
                'current_status' => 'cancelled',
            ]);
        }
    }

    public function test_customer_cannot_cancel_or_view_other_customer_request_idor(): void
    {
        $customerA = User::where('role', 'customer')->first();
        $otherCustomer = User::where('role', 'customer')->where('id', '!=', $customerA->id)->first();

        if (! $otherCustomer) {
            $otherCustomer = User::factory()->create([
                'role' => 'customer',
                'status' => 'active',
            ]);
        }

        $otherRequest = \App\Models\PickupRequest::firstOrCreate(
            ['user_id' => $otherCustomer->id, 'current_status' => 'submitted'],
            [
                'reference_no' => 'REQ-TEST-IDOR-01',
                'pickup_address' => '999 Private St',
                'pickup_city' => 'Pune',
                'pickup_postal_code' => '411001',
                'preferred_date' => now()->addDays(2)->toDateString(),
                'preferred_time_slot' => '09:00 - 12:00',
            ]
        );

        // Cancel attempt should 404 (IDOR protection)
        $response = $this->actingAs($customerA)->postJson("/api/v1/customer/requests/{$otherRequest->uuid}/cancel");
        $response->assertStatus(404);

        // View attempt should 404
        $response = $this->actingAs($customerA)->getJson("/api/v1/customer/requests/{$otherRequest->uuid}");
        $response->assertStatus(404);
    }

    public function test_admin_can_export_reports_csv(): void
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/reports/export-csv');

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    public function test_partner_state_machine_blocks_illegal_status_jump(): void
    {
        $seller = User::where('role', 'seller')->first();
        $partnerProfile = \App\Models\PartnerProfile::where('user_id', $seller->id)->first();

        $assignment = \App\Models\Assignment::firstOrCreate(
            ['partner_id' => $partnerProfile->id, 'status' => 'offered'],
            [
                'pickup_request_id' => \App\Models\PickupRequest::first()->id,
                'assigned_by' => User::where('role', 'admin')->first()->id,
                'notes' => 'Test assignment for FSM',
            ]
        );

        // Attempting to jump directly from offered -> completed must be rejected
        $response = $this->actingAs($seller)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'completed',
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'status' => 'offered',
        ]);
    }

    public function test_document_download_authorization_and_idor(): void
    {
        $seller = User::where('role', 'seller')->first();
        $admin = User::where('role', 'admin')->first();
        $partnerProfile = \App\Models\PartnerProfile::where('user_id', $seller->id)->first();

        // Ensure a dummy file exists on disk for test
        \Illuminate\Support\Facades\Storage::disk('local')->put('partner_documents/test_permit.pdf', 'Dummy PDF content for testing');

        $doc = \App\Models\PartnerDocument::firstOrCreate(
            ['partner_profile_id' => $partnerProfile->id, 'document_type' => 'test_license'],
            [
                'file_path' => 'partner_documents/test_permit.pdf',
                'original_filename' => 'test_permit.pdf',
                'file_size' => 1024,
                'mime_type' => 'application/pdf',
                'verification_status' => 'pending',
            ]
        );

        // Partner owner can download
        $responseSeller = $this->actingAs($seller)->get("/api/v1/seller/documents/{$doc->uuid}/download");
        $responseSeller->assertStatus(200);

        // Admin can download
        $responseAdmin = $this->actingAs($admin)->get("/admin/documents/{$doc->uuid}/download");
        $responseAdmin->assertStatus(200);

        // Another partner cannot download (IDOR protection)
        $otherSeller = User::where('role', 'seller')->where('id', '!=', $seller->id)->first();
        if ($otherSeller) {
            $responseIdor = $this->actingAs($otherSeller)->get("/api/v1/seller/documents/{$doc->uuid}/download");
            $responseIdor->assertStatus(404);
        }
    }

    public function test_login_rate_limiting_blocks_brute_force(): void
    {
        // 5 consecutive failed attempts trigger rate limiter
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'bruteforce@ecotrace.test',
                'password' => 'wrong',
            ]);
        }

        $responseLocked = $this->post('/login', [
            'email' => 'bruteforce@ecotrace.test',
            'password' => 'wrong',
        ]);

        $responseLocked->assertSessionHasErrors(['email']);
        $errors = session('errors')->get('email');
        $this->assertTrue(str_contains($errors[0], 'Too many login attempts'));
    }
}
