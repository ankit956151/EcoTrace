<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustodyTransfer extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'pickup_request_id',
        'from_user_id',
        'to_user_id',
        'from_partner_id',
        'to_partner_id',
        'transfer_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'transfer_time' => 'datetime',
    ];

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(PickupRequest::class);
    }

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function fromPartner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'from_partner_id');
    }

    public function toPartner(): BelongsTo
    {
        return $this->belongsTo(PartnerProfile::class, 'to_partner_id');
    }
}
