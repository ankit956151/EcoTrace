<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ChatbotLead extends Model
{
    protected $fillable = [
        'uuid',
        'visitor_token',
        'user_id',
        'name',
        'email',
        'phone',
        'city',
        'device_type',
        'device_model',
        'quantity',
        'condition',
        'notes',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $lead) {
            if (empty($lead->uuid)) {
                $lead->uuid = (string) Str::uuid();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
