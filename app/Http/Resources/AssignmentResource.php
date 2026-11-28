<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssignmentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'status' => $this->status,
            'offered_at' => $this->offered_at?->toIso8601String(),
            'responded_at' => $this->responded_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'decline_reason' => $this->decline_reason,
            'notes' => $this->notes,
            'partner' => new PartnerProfileResource($this->whenLoaded('partner')),
            'pickup_request' => new PickupRequestResource($this->whenLoaded('pickupRequest')),
        ];
    }
}
