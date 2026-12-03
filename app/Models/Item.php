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
