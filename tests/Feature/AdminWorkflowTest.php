<?php

namespace Tests\Feature;

use App\Models\PartnerProfile;
use App\Models\PickupRequest;
use App\Models\User;
use Tests\TestCase;

class AdminWorkflowTest extends TestCase
{
    public function test_dispatch_form_uses_partner_uuid_not_numeric_id(): void
    {
        $admin = User::where('role', 'admin')->first();
        $submitted = PickupRequest::where('current_status', 'submitted')->first();
        $verified = PartnerProfile::where('verification_status', 'verified')->first();

        $this->assertNotNull($submitted, 'Seeded submitted request expected');
        $this->assertNotNull($verified, 'Seeded verified partner expected');

        $response = $this->actingAs($admin)->get('/admin/requests/' . $submitted->uuid);
        $response->assertStatus(200);
        $response->assertSee('value="' . $verified->uuid . '"', false);
        $response->assertDontSee('value="' . $verified->id . '"', false);
    }

    public function test_dispatch_rejects_numeric_partner_id_with_422(): void
    {
        $admin = User::where('role', 'admin')->first();
        $submitted = PickupRequest::where('current_status', 'submitted')->first();
        $verified = PartnerProfile::where('verification_status', 'verified')->first();

        $response = $this->actingAs($admin)->post('/admin/requests/' . $submitted->uuid . '/assign', [
            'partner_id' => $verified->id, // numeric ids must not bind
        ]);
        $response->assertSessionHasErrors('partner_id');
    }

    public function test_reject_is_blocked_on_terminal_status(): void
    {
        $admin = User::where('role', 'admin')->first();
        $completed = PickupRequest::where('current_status', 'completed')->first();

        $this->assertNotNull($completed);

        $response = $this->actingAs($admin)->post('/admin/requests/' . $completed->uuid . '/reject', [
            'rejection_reason' => 'should not be allowed',
        ]);
        $response->assertSessionHas('error');
        $this->assertSame('completed', $completed->fresh()->current_status);
    }

    public function test_assign_is_blocked_on_terminal_status(): void
    {
        $admin = User::where('role', 'admin')->first();
        $completed = PickupRequest::where('current_status', 'completed')->first();
        $verified = PartnerProfile::where('verification_status', 'verified')->first();

        $this->assertNotNull($completed);

        $response = $this->actingAs($admin)->post('/admin/requests/' . $completed->uuid . '/assign', [
            'partner_id' => $verified->uuid,
        ]);
        $response->assertSessionHas('error');
    }

    public function test_outcome_requires_assignment_before_recording(): void
    {
        $admin = User::where('role', 'admin')->first();
        $submitted = PickupRequest::where('current_status', 'submitted')->first();

        $response = $this->actingAs($admin)->post('/admin/outcomes', [
            'pickup_request_id' => $submitted->id,
            'outcome_type' => 'scrap',
            'quantity' => 1,
            'details' => 'Attempting outcome without any partner assignment.',
        ]);
        $response->assertSessionHas('error');
    }
}
