<?php

namespace App\Services\Requests;

use App\Models\AuditLog;
use App\Models\EwasteCategory;
use App\Models\PickupRequest;
use App\Models\PickupRequestItem;
use App\Models\RequestStatusHistory;
use App\Models\User;
use App\Notifications\RequestSubmittedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePickupRequest
{
    /**
     * Persist a pickup request with items, status history and audit log.
     *
     * @param  array<string, mixed>  $data
     */
    public function handle(User $user, array $data, ?string $source = 'web'): PickupRequest
    {
        $pickupRequest = DB::transaction(function () use ($user, $data, $source) {
            $request = PickupRequest::create([
                'reference_no' => $this->uniqueReference(),
                'user_id' => $user->id,
                'pickup_address' => $data['pickup_address'],
                'pickup_city' => $data['pickup_city'],
                'pickup_postal_code' => $data['pickup_postal_code'],
                'preferred_date' => $data['preferred_date'],
                'preferred_time_slot' => $data['preferred_time_slot'],
                'special_instructions' => $data['special_instructions'] ?? null,
                'current_status' => 'submitted',
            ]);

            $categoryIds = EwasteCategory::whereIn('uuid', collect($data['items'])->pluck('category_uuid'))
                ->pluck('id', 'uuid');

            foreach ($data['items'] as $item) {
                PickupRequestItem::create([
                    'pickup_request_id' => $request->id,
                    'category_id' => $categoryIds[$item['category_uuid']] ?? null,
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'],
                    'condition' => $item['condition'],
                ]);
            }

            RequestStatusHistory::create([
                'pickup_request_id' => $request->id,
                'from_status' => null,
                'to_status' => 'submitted',
                'actor_id' => $user->id,
                'reason' => $source === 'api' ? 'Created via REST API' : 'Request created by customer',
                'created_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => $source === 'api' ? 'api_create_pickup_request' : 'create_request',
                'target_type' => 'PickupRequest',
                'target_id' => $request->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'metadata' => ['reference_no' => $request->reference_no, 'uuid' => $request->uuid],
            ]);

            return $request;
        });

        try {
            $user->notify(new RequestSubmittedNotification($pickupRequest));
        } catch (\Throwable) {
            // Notification delivery must never fail the request.
        }

        return $pickupRequest->load('items.category');
    }

    protected function uniqueReference(): string
    {
        do {
            $reference = 'REQ-'.date('Ymd').'-'.strtoupper(Str::random(5));
        } while (PickupRequest::where('reference_no', $reference)->exists());

        return $reference;
    }
}
