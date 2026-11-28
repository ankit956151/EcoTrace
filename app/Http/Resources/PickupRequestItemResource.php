<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PickupRequestItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'item_name' => $this->item_name,
            'quantity' => $this->quantity,
            'estimated_weight_kg' => $this->estimated_weight_kg,
            'condition' => $this->condition,
            'notes' => $this->notes,
            'category' => new EwasteCategoryResource($this->whenLoaded('category')),
        ];
    }
}
