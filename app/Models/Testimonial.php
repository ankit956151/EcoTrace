<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'author_name',
        'author_role',
        'author_organization',
        'quote',
        'rating',
        'avatar_image',
        'is_demo',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_demo' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
