<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerDocumentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'document_type' => $this->document_type,
            'document_number' => $this->document_number,
            'original_filename' => $this->original_filename,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'expiry_date' => $this->expiry_date?->format('Y-m-d'),
            'verification_status' => $this->verification_status,
            'reviewed_at' => $this->reviewed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'view_url' => route('api.v1.seller.documents.view', $this->uuid),
            'download_url' => route('api.v1.seller.documents.download', $this->uuid),
        ];
    }
}
