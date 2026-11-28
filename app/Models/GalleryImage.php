<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    use HasPublicUuid;

    protected $fillable = [
        'title',
        'alt_text',
        'description',
        'category',
        'image_path',
        'sort_order',
        'is_active',
        'is_sample',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_sample' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function getPublicUrlAttribute(): string
    {
        // Seeded rows reference pre-existing public assets; uploads live on the public disk
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
