<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EwasteCategory extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'name',
        'code',
        'description',
        'image_path',
        'icon',
        'hazardous_level',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function requestItems(): HasMany
    {
        return $this->hasMany(PickupRequestItem::class, 'category_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PickupRequestItem::class, 'category_id');
    }
}
