<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupRequestItem extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'pickup_request_id',
        'category_id',
        'item_name',
        'quantity',
        'estimated_weight_kg',
        'condition',
        'notes',
    ];

    public function pickupRequest(): BelongsTo
    {
        return $this->belongsTo(PickupRequest::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EwasteCategory::class, 'category_id');
    }
}
