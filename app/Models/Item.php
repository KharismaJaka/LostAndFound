<?php

namespace App\Models;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'location_id',
        'latitude',
        'longitude',
        'location_detail',
        'storage_location_id',
        'inventory_code',
        'type',
        'name',
        'description',
        'secret_details',
        'event_date',
        'verification_status',
        'lifecycle_status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'received_by',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'type' => ItemType::class,
            'verification_status' => VerificationStatus::class,
            'lifecycle_status' => ItemLifecycleStatus::class,
            'event_date' => 'date',
            'verified_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function storageLocation(): BelongsTo
    {
        return $this->belongsTo(StorageLocation::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function approvedClaim(): HasOne
    {
        return $this->hasOne(Claim::class)
            ->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value]);
    }

    public function linkedClaims(): HasMany
    {
        return $this->hasMany(Claim::class, 'lost_item_id');
    }

    public function handover(): HasOne
    {
        return $this->hasOne(Handover::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('verification_status', VerificationStatus::Approved->value);
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->where('verification_status', VerificationStatus::Pending->value)
            ->where('lifecycle_status', '!=', ItemLifecycleStatus::Cancelled->value);
    }

    /**
     * Public catalog items:
     * - Must be approved by Satpam.
     * - Lost items in searching or matched status.
     * - Found items ONLY after physically received by Satpam (stored, awaiting_pickup, handed_over, returned).
     */
    public function scopePublicCatalog(Builder $query): Builder
    {
        return $query->approved()
            ->where(function (Builder $subQuery): void {
                $subQuery->where(function (Builder $lostQuery): void {
                    $lostQuery->where('type', ItemType::Lost->value)
                        ->whereIn('lifecycle_status', [
                            ItemLifecycleStatus::Searching->value,
                            ItemLifecycleStatus::Matched->value,
                            ItemLifecycleStatus::Resolved->value,
                        ]);
                })->orWhere(function (Builder $foundQuery): void {
                    $foundQuery->where('type', ItemType::Found->value)
                        ->whereIn('lifecycle_status', [
                            ItemLifecycleStatus::Stored->value,
                            ItemLifecycleStatus::AwaitingPickup->value,
                            ItemLifecycleStatus::HandedOver->value,
                            ItemLifecycleStatus::Returned->value,
                        ]);
                });
            });
    }

    public function scopeAvailableForClaim(Builder $query): Builder
    {
        return $query->approved()
            ->where('type', ItemType::Found->value)
            ->where('lifecycle_status', ItemLifecycleStatus::Stored->value);
    }

    public function scopeWithCoordinates(Builder $query): Builder
    {
        return $query->whereNotNull('items.latitude')
            ->whereNotNull('items.longitude');
    }

    public function scopeWithinRadius(Builder $query, float $latitude, float $longitude, int $radiusMeters): Builder
    {
        $latDelta = ($radiusMeters / 111320.0) * 1.15;
        $cosLat = max(0.1, abs(cos(deg2rad($latitude))));
        $lngDelta = ($radiusMeters / (111320.0 * $cosLat)) * 1.15;

        $haversineSql = '(6371000 * acos(LEAST(1.0, GREATEST(-1.0, cos(radians(?)) * cos(radians(items.latitude)) * cos(radians(items.longitude) - radians(?)) + sin(radians(?)) * sin(radians(items.latitude))))))';

        return $query
            ->withCoordinates()
            ->whereBetween('items.latitude', [$latitude - $latDelta, $latitude + $latDelta])
            ->whereBetween('items.longitude', [$longitude - $lngDelta, $longitude + $lngDelta])
            ->whereRaw("{$haversineSql} <= ?", [$latitude, $longitude, $latitude, $radiusMeters]);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function formattedCoordinates(): ?string
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return number_format((float) $this->latitude, 6, '.', '').', '.number_format((float) $this->longitude, 6, '.', '');
    }

    public function distanceToMeters(float $latitude, float $longitude): ?float
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return self::haversineMeters((float) $this->latitude, (float) $this->longitude, $latitude, $longitude);
    }

    public static function haversineMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLng / 2) ** 2);

        return 2 * $earthRadius * asin(min(1.0, sqrt($a)));
    }

    public function isLost(): bool
    {
        return $this->type === ItemType::Lost;
    }

    public function isFound(): bool
    {
        return $this->type === ItemType::Found;
    }

    public function isCancelled(): bool
    {
        return $this->lifecycle_status === ItemLifecycleStatus::Cancelled;
    }

    public function isAvailableForClaim(): bool
    {
        return $this->isFound()
            && $this->verification_status === VerificationStatus::Approved
            && $this->lifecycle_status === ItemLifecycleStatus::Stored;
    }

    public function isEditableByOwner(): bool
    {
        if ($this->isCancelled() || $this->verification_status === VerificationStatus::Rejected) {
            return false;
        }

        if ($this->verification_status === VerificationStatus::Pending) {
            return true;
        }

        if ($this->verification_status !== VerificationStatus::Approved) {
            return false;
        }

        if ($this->isLost()) {
            return $this->lifecycle_status === ItemLifecycleStatus::Searching
                && ! $this->linkedClaims()->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value, ClaimStatus::Completed->value])->exists();
        }

        return $this->lifecycle_status === ItemLifecycleStatus::AwaitingDeposit;
    }

    public function isCancellableByOwner(): bool
    {
        if ($this->isCancelled() || $this->verification_status === VerificationStatus::Rejected) {
            return false;
        }

        if ($this->isLost()) {
            return $this->lifecycle_status === ItemLifecycleStatus::Searching
                && ! $this->linkedClaims()->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value])->exists();
        }

        return $this->lifecycle_status === ItemLifecycleStatus::AwaitingDeposit;
    }
}
