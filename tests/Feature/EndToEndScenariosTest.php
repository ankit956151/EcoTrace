<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\EwasteCategory;
use App\Models\PartnerProfile;
use App\Models\PickupEvent;
use App\Models\PickupRequest;
use App\Models\ProcessingOutcome;
use App\Models\User;
use Tests\TestCase;

class EndToEndScenariosTest extends TestCase
{
    /**
     * Complete lifecycle test covering Scenario A through Scenario E end-to-end.
     */
    public function test_complete_e2e_scenarios_a_through_e(): void
    {
        // ---------------------------------------------------------
        // SETUP ACTORS
        // ---------------------------------------------------------
        $customer = User::where('email', 'customer@ecotrace.test')->first();
        $admin = User::where('email', 'admin@ecotrace.test')->first();
        $partnerUser = User::where('email', 'partner@ecotrace.test')->first();
        $partnerProfile = PartnerProfile::where('user_id', $partnerUser->id)->first();
        $compCat = EwasteCategory::where('code', 'comp_it')->first();

        $this->assertNotNull($customer);
        $this->assertNotNull($admin);
        $this->assertNotNull($partnerUser);
        $this->assertNotNull($partnerProfile);
        $this->assertNotNull($compCat);

        // ---------------------------------------------------------
        // SCENARIO A: Customer submits e-waste pickup request
        // ---------------------------------------------------------
        $responseA = $this->actingAs($customer)->postJson('/api/v1/customer/requests', [
            'pickup_address' => '99 Innovation Way, Tech Park',
            'pickup_city' => 'Mumbai',
            'pickup_postal_code' => '400076',
            'preferred_date' => now()->addDays(3)->toDateString(),
            'preferred_time_slot' => '10:00 - 13:00',
            'special_instructions' => 'Heavy server racks on 2nd floor.',
            'items' => [
                [
                    'category_uuid' => $compCat->uuid,
                    'item_name' => 'Dell PowerEdge R740 Server',
                    'quantity' => 2,
                    'condition' => 'repairable',
                ],
            ],
        ]);

        $responseA->assertStatus(201)->assertJson(['success' => true]);

        $createdRequest = PickupRequest::where('uuid', $responseA->json('data.uuid'))->first();

        $this->assertNotNull($createdRequest);
        $this->assertEquals('submitted', $createdRequest->current_status);
        $this->assertCount(1, $createdRequest->items);

        // ---------------------------------------------------------
        // SCENARIO B: Admin reviews and assigns verified partner
        // ---------------------------------------------------------
        // Admin views request dossier
        $this->actingAs($admin)
            ->get("/admin/requests/{$createdRequest->uuid}")
            ->assertStatus(200)
            ->assertSee($createdRequest->reference_no);

        // Admin assigns GreenLogix
        $responseB = $this->actingAs($admin)->post("/admin/requests/{$createdRequest->uuid}/assign", [
            'partner_id' => $partnerProfile->uuid,
            'notes' => 'Priority server decommission pickup.',
        ]);

        $responseB->assertRedirect();

        $createdRequest->refresh();
        $this->assertEquals('assigned', $createdRequest->current_status);

        $assignment = Assignment::where('pickup_request_id', $createdRequest->id)
            ->where('partner_id', $partnerProfile->id)
            ->first();

        $this->assertNotNull($assignment);
        $this->assertEquals('offered', $assignment->status);

        // ---------------------------------------------------------
        // SCENARIO C: Partner accepts assignment & completes collection
        // ---------------------------------------------------------
        // Partner sees request in assigned orders
        $this->actingAs($partnerUser)
            ->get('/seller/requests')
            ->assertStatus(200);

        $this->actingAs($partnerUser)
            ->getJson("/api/v1/seller/assignments/{$assignment->uuid}")
            ->assertStatus(200)
            ->assertJsonFragment(['reference_no' => $createdRequest->reference_no]);

        // Partner accepts assignment
        $responseC1 = $this->actingAs($partnerUser)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'accepted',
            'collector_notes' => 'Van scheduled for arrival.',
        ]);
        $responseC1->assertStatus(200);
        $assignment->refresh();
        $this->assertEquals('accepted', $assignment->status);

        // Partner marks the van en route (FSM: accepted -> in_transit)
        $responseC1b = $this->actingAs($partnerUser)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'in_transit',
            'collector_notes' => 'Van departed depot.',
        ]);
        $responseC1b->assertStatus(200);
        $assignment->refresh();
        $this->assertEquals('in_transit', $assignment->status);

        // Partner records doorstep collection handover with actual weight
        $responseC2 = $this->actingAs($partnerUser)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'collected',
            'actual_weight_kg' => 45.5,
            'collector_signature' => 'Ramesh Sharma',
            'customer_acknowledged' => true,
            'collector_notes' => 'Server racks securely loaded in vehicle.',
        ]);
        $responseC2->assertStatus(200);
        $createdRequest->refresh();
        $this->assertEquals('collected', $createdRequest->current_status);

        // Pickup event recorded with actual weight
        $event = PickupEvent::where('pickup_request_id', $createdRequest->id)
            ->where('event_type', 'collected')
            ->first();
        $this->assertNotNull($event);
        $this->assertEquals(45.5, (float) $event->actual_weight_kg);

        // Partner marks received at facility
        $responseC3 = $this->actingAs($partnerUser)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'received',
            'collector_notes' => 'Hardware unboxed at sorting dock.',
        ]);
        $responseC3->assertStatus(200);
        $createdRequest->refresh();
        $this->assertEquals('received', $createdRequest->current_status);

        // Partner marks completed
        $responseC4 = $this->actingAs($partnerUser)->patchJson("/api/v1/seller/assignments/{$assignment->uuid}/status", [
            'status' => 'completed',
            'collector_notes' => 'Ready for material dismantling.',
        ]);
        $responseC4->assertStatus(200);
        $createdRequest->refresh();
        $this->assertEquals('completed', $createdRequest->current_status);

        // ---------------------------------------------------------
        // SCENARIO D: Admin logs recycling outcome & issues certificate
        // ---------------------------------------------------------
        $responseD = $this->actingAs($admin)->post('/admin/outcomes', [
            'pickup_request_id' => $createdRequest->id,
            'outcome_type' => 'recycled_materials',
            'quantity' => 2,
            'recovered_materials_summary' => '32kg Steel chassis, 4kg Copper heatpipes, Gold PCB contacts',
            'details' => 'Dismantled according to CPCB EPR standards.',
        ]);
        $responseD->assertRedirect();

        $outcome = ProcessingOutcome::where('pickup_request_id', $createdRequest->id)->first();
        $this->assertNotNull($outcome);
        $this->assertNotNull($outcome->certificate_reference);
        $this->assertStringStartsWith('CERT-', $outcome->certificate_reference);

        // ---------------------------------------------------------
        // SCENARIO E: Customer views completed status & certificate
        // ---------------------------------------------------------
        // Customer visits tracking view (shell) and reads live data from the API
        $this->actingAs($customer)
            ->get("/customer/requests/{$createdRequest->uuid}/track")
            ->assertStatus(200);

        $this->actingAs($customer)
            ->getJson("/api/v1/customer/requests/{$createdRequest->uuid}/track")
            ->assertStatus(200)
            ->assertJsonFragment(['reference_no' => $createdRequest->reference_no]);

        // Customer visits collection history (shell) and API history
        $this->actingAs($customer)
            ->get('/customer/history')
            ->assertStatus(200);

        $this->actingAs($customer)
            ->getJson('/api/v1/customer/history')
            ->assertStatus(200)
            ->assertJsonFragment(['reference_no' => $createdRequest->reference_no]);

        // Customer views / prints Green Traceability Certificate
        $this->actingAs($customer)
            ->get("/customer/history/{$createdRequest->uuid}/certificate")
            ->assertStatus(200);

        $this->actingAs($customer)
            ->getJson("/api/v1/customer/certificates/{$createdRequest->uuid}")
            ->assertStatus(200)
            ->assertJsonFragment(['reference_no' => $createdRequest->reference_no])
            ->assertJsonFragment(['certificate_reference' => $outcome->certificate_reference]);
    }
}
