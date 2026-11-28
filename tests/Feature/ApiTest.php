<?php

namespace Tests\Feature;

use App\Models\EwasteCategory;
use App\Models\PickupRequest;
use App\Models\User;
use Tests\TestCase;

class ApiTest extends TestCase
{
    public function test_api_health_endpoint(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'status' => 'healthy',
                    'application' => 'EcoTrace E-Waste Management REST API',
                ],
            ]);
    }

    public function test_api_categories_endpoint(): void
    {
        $response = $this->getJson('/api/v1/categories');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'meta' => ['count'],
                'data' => [
                    '*' => ['uuid', 'name', 'code', 'hazardous_level', 'is_active'],
                ],
            ]);
    }

    public function test_api_login_validation_and_auth(): void
    {
        // Invalid credentials
        $responseBad = $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@ecotrace.test',
            'password' => 'wrongpassword',
        ]);
        $responseBad->assertStatus(401)
            ->assertJson(['success' => false]);

        // Valid credentials
        $responseGood = $this->postJson('/api/v1/auth/login', [
            'email' => 'customer@ecotrace.test',
            'password' => 'password',
        ]);
        $responseGood->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'user' => [
                        'email' => 'customer@ecotrace.test',
                        'role' => 'customer',
                    ],
                ],
            ]);
    }

    public function test_api_public_tracking(): void
    {
        $request = PickupRequest::first();

        if ($request) {
            $response = $this->getJson("/api/v1/tracking/{$request->reference_no}");
            $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'reference_no' => $request->reference_no,
                        'current_status' => $request->current_status,
                    ],
                ]);
        }

        // Non-existent reference
        $responseNotFound = $this->getJson('/api/v1/tracking/NON-EXISTENT-REF-999');
        $responseNotFound->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_api_requests_unauthenticated_blocked(): void
    {
        $response = $this->getJson('/api/v1/customer/requests');
        $response->assertStatus(401);
    }

    public function test_api_customer_can_list_and_create_request(): void
    {
        $customer = User::where('role', 'customer')->first();
        $compCat = EwasteCategory::first();

        // List requests
        $responseList = $this->actingAs($customer)->getJson('/api/v1/customer/requests');
        $responseList->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'meta' => [
                    'pagination' => ['total', 'per_page', 'current_page'],
                ],
            ]);

        // Validation error on missing fields
        $responseInvalid = $this->actingAs($customer)->postJson('/api/v1/customer/requests', []);
        $responseInvalid->assertStatus(422)
            ->assertJsonValidationErrors(['pickup_address', 'preferred_date', 'items']);

        // Successful creation
        $responseCreate = $this->actingAs($customer)->postJson('/api/v1/customer/requests', [
            'pickup_address' => '456 Cyber City Tower B',
            'pickup_city' => 'Mumbai',
            'pickup_postal_code' => '400051',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'items' => [
                [
                    'category_uuid' => $compCat->uuid,
                    'item_name' => 'API Generated Tablet Test',
                    'quantity' => 2,
                    'condition' => 'repairable',
                ],
            ],
        ]);

        $responseCreate->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Pickup request created successfully.',
            ]);

        $createdUuid = $responseCreate->json('data.uuid');

        // Customer can view single request
        $responseShow = $this->actingAs($customer)->getJson("/api/v1/customer/requests/{$createdUuid}");
        $responseShow->assertStatus(200)
            ->assertJson(['success' => true]);

        // Customer can cancel own submitted request
        $responseCancel = $this->actingAs($customer)->postJson("/api/v1/customer/requests/{$createdUuid}/cancel");
        $responseCancel->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Pickup request has been cancelled.',
            ]);

        // IDOR Test: Another customer cannot view or cancel this request
        $otherCustomer = User::where('role', 'customer')->where('id', '!=', $customer->id)->first();
        if ($otherCustomer) {
            $responseIdor = $this->actingAs($otherCustomer)->getJson("/api/v1/customer/requests/{$createdUuid}");
            $responseIdor->assertStatus(404);
        }
    }
}
