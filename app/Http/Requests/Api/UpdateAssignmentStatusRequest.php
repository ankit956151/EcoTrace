<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssignmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:accepted,declined,in_transit,collected,received,completed'],
            'actual_weight_kg' => ['required_if:status,collected', 'nullable', 'numeric', 'min:0.1', 'max:50000'],
            'collector_signature' => ['required_if:status,collected', 'nullable', 'string', 'max:255'],
            'customer_acknowledged' => ['exclude_unless:status,collected', 'accepted'],
            'decline_reason' => ['required_if:status,declined', 'nullable', 'string', 'max:500'],
            'collector_notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
