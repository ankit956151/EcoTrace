<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PickupEventResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'event_type' => $this->event_type,
            'event_time' => $this->event_time?->toIso8601String(),
            'actual_quantity_collected' => $this->actual_quantity_collected,
            'actual_weight_kg' => $this->actual_weight_kg,
            // collector_signature_token is a raw execution artifact and is
            // intentionally never serialized to clients.
            'customer_acknowledgement' => (bool) $this->customer_acknowledgement,
            'notes' => $this->notes,
            'actor' => $this->whenLoaded('actor', fn () => [
                'uuid' => $this->actor?->uuid,
                'name' => $this->actor?->name,
            ]),
        ];
    }
}
