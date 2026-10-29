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
        $response->assertSee('Customer Dashboard');
    }

    public function test_customer_can_create_pickup_request(): void
    {
        $customer = User::where('role', 'customer')->first();
        $category = EwasteCategory::first();

        $response = $this->actingAs($customer)->post('/customer/requests', [
            'pickup_address' => '123 Tech Park',
            'pickup_city' => 'Mumbai',
            'pickup_postal_code' => '400001',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time_slot' => '09:00 - 12:00',
            'items' => [
                [
                    'category_id' => $category->id,
                    'item_name' => 'Dell Latitude Laptop',
                    'quantity' => 1,
                    'condition' => 'repairable',
                ],
            ],
        ]);

        $response->assertRedirect('/customer/dashboard');
        $this->assertDatabaseHas('pickup_requests', [
            'user_id' => $customer->id,
            'pickup_address' => '123 Tech Park',
            'current_status' => 'submitted',
        ]);
    }
}
