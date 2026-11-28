<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePartnerDocumentRequest extends FormRequest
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
            'document_number' => ['required', 'string', 'max:100'],
            'expires_at' => ['required', 'date', 'after:today'],
            'document_file' => ['required', 'file', 'max:10240', 'mimes:pdf,png,jpg,jpeg'],
        ];
    }
}
