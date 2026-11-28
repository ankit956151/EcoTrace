<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcessingOutcome extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'pickup_request_id',
        'partner_id',
        'outcome_type',
        'details',
        'quantity',
        'recovered_materials_summary',
        'certificate_reference',
        'recorded_by',
    ];

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(PickupRequest::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'partner_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
