<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PickupRequest extends Model
{
    use HasFactory, HasPublicUuid;

    protected $fillable = [
        'uuid',
        'reference_no',
        'user_id',
        'organization_id',
        'pickup_address',
        'pickup_city',
        'pickup_postal_code',
        'preferred_date',
        'preferred_time_slot',
        'special_instructions',
        'current_status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PickupRequestItem::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->whereIn('status', ['offered', 'accepted', 'in_transit', 'collected', 'received', 'completed'])->latestOfMany();
    }

    /**
     * The assignment that actually fulfilled this request (any stage other
     * than withdrawn/declined). Used for outcome attribution and certificates.
     */
    public function latestAssignment(): HasOne
    {
        return $this->hasOne(Assignment::class)->whereNotIn('status', ['withdrawn', 'declined'])->latestOfMany();
    }

    public function events(): HasMany
    {
        return $this->hasMany(PickupEvent::class);
    }

    public function custodyTransfers(): HasMany
    {
        return $this->hasMany(CustodyTransfer::class);
    }

    public function processingOutcomes(): HasMany
    {
        return $this->hasMany(ProcessingOutcome::class);
    }

    public function evidenceFiles(): HasMany
    {
        return $this->hasMany(EvidenceFile::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class);
    }
}
