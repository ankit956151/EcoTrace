<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogArticle extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'author_name',
        'author_role',
        'image_path',
        'reading_time_minutes',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'reading_time_minutes' => 'integer',
        'published_at' => 'datetime',
    ];
}
