<?php

namespace App\Services;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\UserRole;
use App\Exceptions\DomainException;
use App\Models\Claim;
use App\Models\Handover;
use App\Models\Item;
use App\Models\User;
use App\Notifications\HandoverConfirmedNotification;
use App\Notifications\HandoverDisputedNotification;
use App\Notifications\HandoverDisputeResolvedNotification;
use App\Notifications\HandoverRecordedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class HandoverService
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function recordHandover(Claim $claim, User $officer, ?string $notes = null): Handover
    {
        if (! $officer->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat mencatat serah terima barang.', 403);
        }

        return DB::transaction(function () use ($claim, $officer, $notes): Handover {
            // Consistent lock ordering: Item -> Claim
            $lockedItem = Item::query()->whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            $lockedClaim = Claim::query()->whereKey($claim->id)->lockForUpdate()->firstOrFail();

            if ($lockedClaim->status !== ClaimStatus::Approved) {
                throw new DomainException('Barang hanya dapat diserahterimakan untuk klaim yang sudah disetujui.');
            }

            if ($lockedItem->lifecycle_status !== ItemLifecycleStatus::AwaitingPickup) {
                throw new DomainException('Status barang tidak berada pada tahap menunggu pengambilan.');
            }

            if ($lockedClaim->handover()->exists()) {
                throw new DomainException('Serah terima untuk klaim ini sudah tercatat.', 409);
            }

            $handover = Handover::create([
                'item_id' => $lockedItem->id,
                'claim_id' => $lockedClaim->id,
                'officer_id' => $officer->id,
                'recipient_id' => $lockedClaim->user_id,
                'storage_location_id' => $lockedItem->storage_location_id,
                'handed_over_at' => now(),
                'notes' => $notes,
            ]);

            $lockedItem->update([
                'lifecycle_status' => ItemLifecycleStatus::HandedOver,
            ]);

            $this->activityLog->log(
                $officer,
                'handover.recorded',
                $handover,
                "Satpam {$officer->name} menyerahkan barang \"{$lockedItem->name}\" kepada {$lockedClaim->user->name}.",
            );

            $handover->load(['item', 'recipient']);
            $handover->recipient->notify(new HandoverRecordedNotification($handover));

            return $handover;
        });
    }

    public function confirmReceipt(Claim $claim, User $recipient): Handover
    {
        return DB::transaction(function () use ($claim, $recipient): Handover {
            // Consistent lock ordering: Items ascending -> Claim -> Handover
            $itemIds = array_values(array_unique(array_filter([$claim->item_id, $claim->lost_item_id])));
            sort($itemIds);

            $lockedItems = Item::query()
                ->whereIn('id', $itemIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lockedClaim = Claim::query()->whereKey($claim->id)->lockForUpdate()->firstOrFail();
            $handover = Handover::query()->where('claim_id', $lockedClaim->id)->lockForUpdate()->first();

            /** @var Item $lockedItem */
            $lockedItem = $lockedItems->get($lockedClaim->item_id);

            if ($lockedClaim->user_id !== $recipient->id) {
                throw new DomainException('Anda tidak berhak mengonfirmasi penerimaan barang ini.', 403);
            }

            if (! $handover) {
                throw new DomainException('Serah terima barang belum dicatat oleh Satpam.');
            }

            if ($handover->recipient_confirmed_at !== null) {
                throw new DomainException('Penerimaan barang sudah dikonfirmasi sebelumnya.', 409);
            }

            $handover->update([
                'recipient_confirmed_at' => now(),
            ]);

            $lockedClaim->update([
                'status' => ClaimStatus::Completed,
            ]);

            $lockedItem->update([
                'lifecycle_status' => ItemLifecycleStatus::Returned,
            ]);

            if ($lockedClaim->lost_item_id) {
                /** @var Item|null $lostItem */
                $lostItem = $lockedItems->get($lockedClaim->lost_item_id);
                if ($lostItem && $lostItem->lifecycle_status !== ItemLifecycleStatus::Cancelled) {
                    $lostItem->update(['lifecycle_status' => ItemLifecycleStatus::Resolved]);
                }
            }

            $this->activityLog->log(
                $recipient,
                'handover.confirmed',
                $handover,
                "{$recipient->name} mengonfirmasi penerimaan barang \"{$lockedItem->name}\". Proses selesai.",
            );

            $handover->load(['item', 'recipient', 'officer']);
            if ($handover->officer) {
                $handover->officer->notify(new HandoverConfirmedNotification($handover));
            }

            return $handover->fresh();
        });
    }

    public function reportDispute(Claim $claim, User $recipient, string $reason): Handover
    {
        return DB::transaction(function () use ($claim, $recipient, $reason): Handover {
            $lockedClaim = Claim::query()->whereKey($claim->id)->lockForUpdate()->firstOrFail();
            $handover = Handover::query()->where('claim_id', $lockedClaim->id)->lockForUpdate()->first();

            if ($lockedClaim->user_id !== $recipient->id) {
                throw new DomainException('Anda tidak berhak melaporkan kendala untuk klaim ini.', 403);
            }

            if (! $handover) {
                throw new DomainException('Serah terima belum tercatat.');
            }

            if ($handover->recipient_confirmed_at !== null) {
                throw new DomainException('Penerimaan sudah dikonfirmasi sebelumnya.');
            }

            $handover->update([
                'disputed_at' => now(),
                'dispute_reason' => $reason,
                'dispute_resolved_at' => null,
                'dispute_resolved_by' => null,
                'dispute_resolution_notes' => null,
            ]);

            $this->activityLog->log(
                $recipient,
                'handover.disputed',
                $handover,
                "{$recipient->name} melaporkan kendala serah terima: {$reason}",
            );

            $handover->load(['item', 'recipient']);
            $recipients = User::query()
                ->whereIn('role', [UserRole::Satpam->value, UserRole::Admin->value])
                ->active()
                ->get();

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients, new HandoverDisputedNotification($handover));
            }

            return $handover->fresh();
        });
    }

    /**
     * Satpam follows up a handover dispute and asks the recipient to re-confirm receipt.
     * Satpam NEVER sets recipient_confirmed_at on behalf of the user.
     */
    public function resolveDispute(Handover $handover, User $satpam, string $resolutionNotes): Handover
    {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat menindaklanjuti sengketa serah terima.', 403);
        }

        return DB::transaction(function () use ($handover, $satpam, $resolutionNotes): Handover {
            $lockedHandover = Handover::query()->whereKey($handover->id)->lockForUpdate()->firstOrFail();

            if ($lockedHandover->recipient_confirmed_at !== null) {
                throw new DomainException('Serah terima sudah dikonfirmasi penerima.', 409);
            }

            if ($lockedHandover->disputed_at === null) {
                throw new DomainException('Tidak ada laporan sengketa pada serah terima ini.');
            }

            if ($lockedHandover->dispute_resolved_at !== null) {
                throw new DomainException('Sengketa serah terima ini sudah ditindaklanjuti sebelumnya.', 409);
            }

            $lockedHandover->update([
                'dispute_resolved_at' => now(),
                'dispute_resolved_by' => $satpam->id,
                'dispute_resolution_notes' => $resolutionNotes,
            ]);

            $lockedHandover->load(['item', 'recipient']);

            $this->activityLog->log(
                $satpam,
                'handover.dispute_resolved',
                $lockedHandover,
                "Satpam {$satpam->name} menindaklanjuti sengketa serah terima \"{$lockedHandover->item->name}\" dan meminta konfirmasi ulang dari {$lockedHandover->recipient->name}.",
                ['resolution_notes' => $resolutionNotes],
            );

            $lockedHandover->recipient->notify(new HandoverDisputeResolvedNotification($lockedHandover));

            return $lockedHandover->fresh(['item', 'recipient', 'disputeResolver']);
        });
    }
}
