<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\EwasteCategory;
use App\Models\PartnerDocument;
use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class UuidSecurityTest extends TestCase
{
    public function test_uuid_is_automatically_generated_on_model_creation(): void
    {
        $customer = User::where('role', 'customer')->first();

        $request = PickupRequest::create([
            'reference_no' => 'REQ-TEST-UUID-' . uniqid(),
            'user_id' => $customer->id,
            'pickup_address' => '77 Green Valley Tech Hub',
            'pickup_city' => 'Mumbai',
            'pickup_postal_code' => '400001',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'preferred_time_slot' => '09:00 - 12:00',
            'current_status' => 'submitted',
        ]);

        $this->assertNotNull($request->uuid);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $request->uuid
        );
    }

    public function test_all_existing_records_have_unique_uuids(): void
    {
        $tables = [
            'users',
            'pickup_requests',
            'partner_profiles',
            'assignments',
            'partner_documents',
            'custody_transfers',
            'processing_outcomes',
        ];

        foreach ($tables as $table) {
            $totalCount = DB::table($table)->count();
            $uniqueUuidCount = DB::table($table)->distinct()->count('uuid');
            $nullCount = DB::table($table)->whereNull('uuid')->count();

            $this->assertEquals(0, $nullCount, "Table {$table} contains null UUIDs.");
            $this->assertEquals($totalCount, $uniqueUuidCount, "Table {$table} contains duplicate UUIDs.");
        }
    }

    public function test_route_model_binding_and_lookup_resolves_records_via_uuid(): void
    {
        $customer = User::where('role', 'customer')->first();
        $request = PickupRequest::where('user_id', $customer->id)->first();

        $this->assertNotNull($request);
        $this->assertNotNull($request->uuid);

        // Access view using UUID in the URL (shell) and read the record via API
        $response = $this->actingAs($customer)->get("/customer/requests/{$request->uuid}");
        $response->assertStatus(200);

        $this->actingAs($customer)
            ->getJson("/api/v1/customer/requests/{$request->uuid}")
            ->assertStatus(200)
            ->assertJsonFragment(['reference_no' => $request->reference_no]);
    }

    public function test_public_and_dashboard_rendered_links_use_uuids_not_numeric_ids(): void
    {
        $customer = User::where('role', 'customer')->first();
        $request = PickupRequest::where('user_id', $customer->id)->latest()->first();

        $response = $this->actingAs($customer)->getJson('/api/v1/customer/dashboard');
        $response->assertStatus(200);
        $response->assertJsonPath('data.requests.0.uuid', $request->uuid);
        $response->assertJsonMissingPath('data.requests.0.id');
    }

    public function test_api_responses_do_not_expose_sequential_numeric_ids(): void
    {
        $customer = User::where('role', 'customer')->first();
        $category = EwasteCategory::first();

        $createResponse = $this->actingAs($customer)->postJson('/api/v1/customer/requests', [
            'pickup_address' => '500 Silicon Heights',
            'pickup_city' => 'Bengaluru',
            'pickup_postal_code' => '560001',
            'preferred_date' => now()->addDays(4)->toDateString(),
            'preferred_time_slot' => '14:00 - 18:00',
            'items' => [
                [
                    'category_uuid' => $category->uuid,
                    'item_name' => 'Legacy Server Power Supply',
                    'quantity' => 1,
                    'condition' => 'scrap',
                ],
            ],
        ]);

        $createResponse->assertStatus(201);
        $returnedUuid = $createResponse->json('data.uuid');

        $this->assertNull($createResponse->json('data.id'));
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $returnedUuid
        );

        // Fetch single resource using UUID
        $showResponse = $this->actingAs($customer)->getJson("/api/v1/customer/requests/{$returnedUuid}");
        $showResponse->assertStatus(200);
        $this->assertEquals($returnedUuid, $showResponse->json('data.uuid'));
        $this->assertNull($showResponse->json('data.id'));
    }

    public function test_idor_protection_remains_active_with_uuids(): void
    {
        $customerA = User::where('role', 'customer')->first();
        $customerB = User::where('role', 'customer')->where('id', '!=', $customerA->id)->first();

        if (! $customerB) {
            $customerB = User::create([
                'name' => 'Customer B',
                'email' => 'customer_b_test@ecotrace.test',
                'password' => 'password',
                'role' => 'customer',
                'status' => 'active',
            ]);
        }

        $requestA = PickupRequest::where('user_id', $customerA->id)->first();

        // Customer B cannot access Customer A's request even with valid UUID knowledge
        $unauthorizedResponse = $this->actingAs($customerB)->getJson("/api/v1/customer/requests/{$requestA->uuid}");
        $unauthorizedResponse->assertStatus(404);
    }
}
