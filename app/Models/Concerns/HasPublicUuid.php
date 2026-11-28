<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait HasPublicUuid
{
    /**
     * Boot the trait to generate UUIDv4 on creation if missing.
     */
    protected static function bootHasPublicUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Route model binding uses the public UUID by default.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Resolve route binding strictly by the public UUID. Numeric IDs are
     * intentionally NOT accepted so internal identifiers never leak.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $field = $field ?? $this->getRouteKeyName();

        if ($field === 'uuid') {
            return $this->where('uuid', $value)->first();
        }

        return parent::resolveRouteBinding($value, $field);
    }

    /**
     * Scope query to find by public UUID only.
     */
    public function scopeWhereIdentifier(Builder $query, string|int $identifier): Builder
    {
        return $query->where('uuid', (string) $identifier);
    }
}
