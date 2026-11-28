<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProcessingOutcomeResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'outcome_type' => $this->outcome_type,
            'details' => $this->details,
            'quantity' => $this->quantity,
            'recovered_materials_summary' => $this->recovered_materials_summary,
            'certificate_reference' => $this->certificate_reference,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
