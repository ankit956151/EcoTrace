<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupEvent extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'pickup_request_id',
        'assignment_id',
        'event_type',
        'event_time',
        'actor_id',
        'actual_quantity_collected',
        'actual_weight_kg',
        'collector_signature_token',
        'customer_acknowledgement',
        'notes',
    ];

    protected $casts = [
        'event_time' => 'datetime',
        'customer_acknowledgement' => 'boolean',
    ];

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(PickupRequest::class);
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
