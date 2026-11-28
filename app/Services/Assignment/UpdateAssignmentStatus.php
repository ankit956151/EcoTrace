<?php

namespace App\Services\Assignment;

use App\Models\Assignment;
use App\Models\AuditLog;
use App\Models\PartnerProfile;
use App\Models\PickupEvent;
use App\Models\RequestStatusHistory;
use App\Models\User;
use App\Notifications\PickupStatusUpdatedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateAssignmentStatus
{
    /**
     * Legal finite-state-machine transitions for an assignment.
     *
     * @var array<string, list<string>>
     */
    public const TRANSITIONS = [
        'offered' => ['accepted', 'declined'],
        'accepted' => ['in_transit'],
        'in_transit' => ['collected'],
        'collected' => ['received'],
        'received' => ['completed'],
        'completed' => [],
        'declined' => [],
        'withdrawn' => [],
    ];

    /**
     * Apply a status transition and keep the pickup request, history,
     * pickup event, audit log and notifications in sync.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(Assignment $assignment, User $actor, PartnerProfile $partner, array $data, bool $customerAcknowledged = false): Assignment
    {
        $newStatus = $data['status'];

        DB::transaction(function () use ($assignment, $actor, $partner, $data, $newStatus, $customerAcknowledged) {
            // Lock the assignment row so concurrent PATCHes cannot both pass the FSM check.
            $assignment = Assignment::whereKey($assignment->id)->lockForUpdate()->firstOrFail();
            $currentStatus = $assignment->status;

            if (! in_array($newStatus, self::TRANSITIONS[$currentStatus] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Invalid status transition from '{$currentStatus}' to '{$newStatus}'.",
                ]);
            }

            $updates = [
                'status' => $newStatus,
                'responded_at' => $assignment->responded_at ?: now(),
                'notes' => $data['collector_notes'] ?? $assignment->notes,
            ];

            if ($newStatus === 'declined' && ! empty($data['decline_reason'])) {
                $updates['decline_reason'] = $data['decline_reason'];
            }

            $assignment->update($updates);

            $pickupRequest = $assignment->pickupRequest;

            if (! $pickupRequest) {
                return;
            }

            $requestStatus = match ($newStatus) {
                'accepted', 'in_transit' => 'assigned',
                'declined' => 'submitted',
                'collected' => 'collected',
                'received' => 'received',
                'completed' => 'completed',
                default => $pickupRequest->current_status,
            };

            $oldStatus = $pickupRequest->current_status;
            $pickupRequest->update(['current_status' => $requestStatus]);

            RequestStatusHistory::create([
                'pickup_request_id' => $pickupRequest->id,
                'from_status' => $oldStatus,
                'to_status' => $requestStatus,
                'actor_id' => $actor->id,
                'reason' => 'Partner updated status to '.$newStatus,
                'created_at' => now(),
            ]);

            if ($newStatus === 'collected') {
                PickupEvent::create([
                    'pickup_request_id' => $pickupRequest->id,
                    'assignment_id' => $assignment->id,
                    'event_type' => 'collected',
                    'actor_id' => $actor->id,
                    'actual_quantity_collected' => $pickupRequest->items()->sum('quantity'),
                    'actual_weight_kg' => $data['actual_weight_kg'],
                    'collector_signature_token' => 'SIG-'.mb_strtoupper(preg_replace('/[^A-Za-z0-9]+/', '-', $data['collector_signature'])),
                    'customer_acknowledgement' => $customerAcknowledged,
                    'notes' => $data['collector_notes'] ?? 'Doorstep handover verified by collection driver.',
                ]);
            }

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'partner_update_status',
                'target_type' => 'Assignment',
                'target_id' => $assignment->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => [
                    'partner_id' => $partner->id,
                    'new_status' => $newStatus,
                    'request_reference' => $pickupRequest->reference_no,
                ],
            ]);

            try {
                $pickupRequest->user?->notify(new PickupStatusUpdatedNotification($pickupRequest, $requestStatus));
            } catch (\Throwable) {
                // Non-blocking notification delivery.
            }
        });

        return $assignment->fresh(['pickupRequest.items.category', 'pickupRequest.user']);
    }
}
