<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HowItWorksStep extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'step_number',
        'title',
        'description',
        'icon',
        'badge',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'step_number' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
