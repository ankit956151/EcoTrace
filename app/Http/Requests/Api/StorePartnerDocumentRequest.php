<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePartnerDocumentRequest extends FormRequest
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
            'document_type' => ['required', 'string', Rule::in([
                // UI (seller/documents.blade.php) document type vocabulary
                'pollution_board_license',
                'corporate_registration',
                'hazardous_transport_permit',
                'gst_certificate',
                // Seeder/compliance vocabulary (kept for consistency with seeded records)
                'spcb_authorization',
                'cpcb_license',
                'epr_authorization',
                'insurance',
                'other',
            ])],
            'document_number' => ['required', 'string', 'max:100'],
            'expires_at' => ['required', 'date', 'after:today'],
            'document_file' => ['required', 'file', 'max:10240', 'mimes:pdf,png,jpg,jpeg'],
        ];
    }
}
