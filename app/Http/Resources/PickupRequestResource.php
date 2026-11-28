<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PickupRequestResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'reference_no' => $this->reference_no,
            'current_status' => $this->current_status,
            'pickup_address' => $this->pickup_address,
            'pickup_city' => $this->pickup_city,
            'pickup_postal_code' => $this->pickup_postal_code,
            'preferred_date' => $this->preferred_date?->format('Y-m-d'),
            'preferred_time_slot' => $this->preferred_time_slot,
            'special_instructions' => $this->special_instructions,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            // Minimal contact payload; full profile (email/role/status) stays
            // on the owner's own /profile endpoint only.
            'customer' => new CustomerContactResource($this->whenLoaded('user')),
            'items' => PickupRequestItemResource::collection($this->whenLoaded('items')),
            'active_assignment' => new AssignmentResource($this->whenLoaded('activeAssignment')),
            'assignments' => AssignmentResource::collection($this->whenLoaded('assignments')),
            'events' => PickupEventResource::collection($this->whenLoaded('events')),
            'status_histories' => RequestStatusHistoryResource::collection($this->whenLoaded('statusHistories')),
            'processing_outcomes' => ProcessingOutcomeResource::collection($this->whenLoaded('processingOutcomes')),
        ];
    }
}
