<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'contact_email',
        'contact_phone',
        'registration_no',
        'address',
        'city',
        'postal_code',
        'status',
    ];

    public function partnerProfiles(): HasMany
    {
        return $this->hasMany(PartnerProfile::class);
    }

    public function pickupRequests(): HasMany
    {
        return $this->hasMany(PickupRequest::class);
    }
}
