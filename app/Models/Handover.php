<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Handover extends Model
{
    protected $fillable = [
        'item_id',
        'claim_id',
        'officer_id',
        'recipient_id',
        'storage_location_id',
        'handed_over_at',
        'recipient_confirmed_at',
        'disputed_at',
        'dispute_reason',
        'dispute_resolved_at',
        'dispute_resolved_by',
        'dispute_resolution_notes',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'handed_over_at' => 'datetime',
            'recipient_confirmed_at' => 'datetime',
            'disputed_at' => 'datetime',
            'dispute_resolved_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function disputeResolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispute_resolved_by');
    }

    public function storageLocation(): BelongsTo
    {
        return $this->belongsTo(StorageLocation::class);
    }

    public function isConfirmed(): bool
    {
        return $this->recipient_confirmed_at !== null;
    }

    public function isDisputed(): bool
    {
        return $this->disputed_at !== null
            && $this->dispute_resolved_at === null
            && $this->recipient_confirmed_at === null;
    }

    public function isDisputeResolved(): bool
    {
        return $this->disputed_at !== null && $this->dispute_resolved_at !== null;
    }
}
