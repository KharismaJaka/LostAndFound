<?php

namespace App\Services;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Exceptions\DomainException;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use App\Notifications\ClaimReviewedNotification;
use App\Notifications\NewClaimSubmittedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ClaimService
{
    public function __construct(
        private ActivityLogService $activityLog,
        private FileStorageService $fileStorage,
    ) {}

    /**
     * @param  array{ownership_description: string, lost_item_id?: ?int}  $data
     * @param  array<int, UploadedFile>  $evidences
     */
    public function submitClaim(Item $item, User $claimant, array $data, array $evidences = []): Claim
    {
        if (! $claimant->isUser()) {
            throw new DomainException('Hanya akun pengguna yang dapat mengajukan klaim kepemilikan.', 403);
        }

        return DB::transaction(function () use ($item, $claimant, $data, $evidences): Claim {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $lockedItem->isFound()) {
                throw new DomainException('Klaim kepemilikan hanya dapat diajukan untuk barang temuan.');
            }

            if ($lockedItem->verification_status !== VerificationStatus::Approved || $lockedItem->lifecycle_status !== ItemLifecycleStatus::Stored) {
                throw new DomainException('Barang ini belum tersedia atau tidak lagi tersedia untuk diklaim.');
            }

            if ($lockedItem->user_id === $claimant->id) {
                throw new DomainException('Anda tidak dapat mengklaim barang temuan yang Anda laporkan sendiri.');
            }

            $duplicateExists = Claim::query()
                ->where('item_id', $lockedItem->id)
                ->where('user_id', $claimant->id)
                ->whereIn('status', [ClaimStatus::Pending->value, ClaimStatus::Approved->value])
                ->exists();

            if ($duplicateExists) {
                throw new DomainException('Anda sudah memiliki pengajuan klaim aktif untuk barang ini.', 409);
            }

            $lostItemId = $data['lost_item_id'] ?? null;
            if ($lostItemId) {
                $lostItem = Item::query()->find($lostItemId);
                if (
                    ! $lostItem
                    || $lostItem->user_id !== $claimant->id
                    || ! $lostItem->isLost()
                    || $lostItem->verification_status !== VerificationStatus::Approved
                    || $lostItem->lifecycle_status !== ItemLifecycleStatus::Searching
                ) {
                    throw new DomainException('Laporan kehilangan yang ditautkan tidak valid.');
                }
            }

            $claim = Claim::create([
                'item_id' => $lockedItem->id,
                'user_id' => $claimant->id,
                'lost_item_id' => $lostItemId,
                'ownership_description' => $data['ownership_description'],
                'status' => ClaimStatus::Pending,
            ]);

            if (! empty($evidences)) {
                $this->fileStorage->storeClaimEvidences($claim, $evidences);
            }

            $this->activityLog->log(
                $claimant,
                'claim.submitted',
                $claim,
                "{$claimant->name} mengajukan klaim untuk barang \"{$lockedItem->name}\".",
            );

            $satpams = User::query()->role(UserRole::Satpam)->active()->get();
            if ($satpams->isNotEmpty()) {
                Notification::send($satpams, new NewClaimSubmittedNotification($claim->load(['user', 'item'])));
            }

            return $claim->load(['item', 'evidences']);
        });
    }

    public function reviewClaim(
        Claim $claim,
        User $satpam,
        bool $approve,
        ?string $pickupInformation = null,
        ?string $rejectionReason = null,
    ): Claim {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat memeriksa pengajuan klaim.', 403);
        }

        if ($approve && blank($pickupInformation)) {
            throw new DomainException('Informasi lokasi dan waktu pengambilan wajib diisi saat menyetujui klaim.');
        }

        if (! $approve && blank($rejectionReason)) {
            throw new DomainException('Alasan penolakan wajib diisi saat menolak klaim.');
        }

        return DB::transaction(function () use ($claim, $satpam, $approve, $pickupInformation, $rejectionReason): Claim {
            $lockedItem = Item::query()->whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            $lockedClaim = Claim::query()->whereKey($claim->id)->lockForUpdate()->firstOrFail();

            if ($lockedClaim->status !== ClaimStatus::Pending) {
                throw new DomainException('Klaim ini sudah diperiksa sebelumnya.', 409);
            }

            if (! $lockedItem->isFound() || $lockedItem->verification_status !== VerificationStatus::Approved) {
                throw new DomainException('Barang tidak valid untuk verifikasi klaim.');
            }

            if ($approve) {
                if ($lockedItem->lifecycle_status !== ItemLifecycleStatus::Stored) {
                    throw new DomainException('Barang tidak lagi tersedia untuk disetujui klaimnya.', 409);
                }

                $alreadyApproved = Claim::query()
                    ->where('item_id', $lockedItem->id)
                    ->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value])
                    ->exists();

                if ($alreadyApproved) {
                    throw new DomainException('Sudah terdapat klaim yang disetujui untuk barang ini.', 409);
                }

                $lockedClaim->update([
                    'status' => ClaimStatus::Approved,
                    'reviewed_by' => $satpam->id,
                    'reviewed_at' => now(),
                    'pickup_information' => $pickupInformation,
                    'rejection_reason' => null,
                ]);

                $lockedItem->update([
                    'lifecycle_status' => ItemLifecycleStatus::AwaitingPickup,
                ]);

                if ($lockedClaim->lost_item_id) {
                    Item::query()
                        ->whereKey($lockedClaim->lost_item_id)
                        ->where('lifecycle_status', ItemLifecycleStatus::Searching->value)
                        ->update(['lifecycle_status' => ItemLifecycleStatus::Matched->value]);
                }

                // Auto-reject competing pending claims cleanly
                $otherPendingClaims = Claim::query()
                    ->with('user', 'item')
                    ->where('item_id', $lockedItem->id)
                    ->whereKeyNot($lockedClaim->id)
                    ->where('status', ClaimStatus::Pending->value)
                    ->get();

                foreach ($otherPendingClaims as $otherClaim) {
                    $otherClaim->update([
                        'status' => ClaimStatus::Rejected,
                        'reviewed_by' => $satpam->id,
                        'reviewed_at' => now(),
                        'rejection_reason' => 'Klaim lain untuk barang ini telah disetujui.',
                    ]);

                    $otherClaim->user->notify(new ClaimReviewedNotification($otherClaim));
                }

                $this->activityLog->log(
                    $satpam,
                    'claim.approved',
                    $lockedClaim,
                    "Satpam {$satpam->name} menyetujui klaim #{$lockedClaim->id} atas barang \"{$lockedItem->name}\".",
                );

                $lockedClaim->load('item', 'user');
                $lockedClaim->user->notify(new ClaimReviewedNotification($lockedClaim));
            } else {
                $lockedClaim->update([
                    'status' => ClaimStatus::Rejected,
                    'reviewed_by' => $satpam->id,
                    'reviewed_at' => now(),
                    'rejection_reason' => $rejectionReason,
                ]);

                $this->activityLog->log(
                    $satpam,
                    'claim.rejected',
                    $lockedClaim,
                    "Satpam {$satpam->name} menolak klaim #{$lockedClaim->id}. Alasan: {$rejectionReason}",
                );

                $lockedClaim->load('item', 'user');
                $lockedClaim->user->notify(new ClaimReviewedNotification($lockedClaim));
            }

            return $lockedClaim->fresh(['item', 'user', 'evidences']);
        });
    }

    public function cancelClaim(Claim $claim, User $actor): Claim
    {
        return DB::transaction(function () use ($claim, $actor): Claim {
            $lockedClaim = Claim::query()->whereKey($claim->id)->lockForUpdate()->firstOrFail();
            $lockedItem = Item::query()->whereKey($lockedClaim->item_id)->lockForUpdate()->firstOrFail();

            if ($actor->isUser()) {
                if ($lockedClaim->user_id !== $actor->id) {
                    throw new DomainException('Anda tidak memiliki izin membatalkan klaim ini.', 403);
                }

                if ($lockedClaim->status !== ClaimStatus::Pending) {
                    throw new DomainException('Hanya klaim yang masih menunggu yang dapat dibatalkan oleh pengguna.');
                }
            } elseif ($actor->isSatpam()) {
                if (! in_array($lockedClaim->status, [ClaimStatus::Pending, ClaimStatus::Approved], true)) {
                    throw new DomainException('Klaim pada status ini tidak dapat dibatalkan.');
                }

                if ($lockedClaim->handover()->exists()) {
                    throw new DomainException('Klaim yang sudah diserahterimakan tidak dapat dibatalkan.');
                }
            } else {
                throw new DomainException('Anda tidak memiliki izin membatalkan klaim ini.', 403);
            }

            $wasApproved = $lockedClaim->status === ClaimStatus::Approved;

            $lockedClaim->update([
                'status' => ClaimStatus::Cancelled,
            ]);

            if ($wasApproved && $lockedItem->lifecycle_status === ItemLifecycleStatus::AwaitingPickup) {
                $lockedItem->update([
                    'lifecycle_status' => ItemLifecycleStatus::Stored,
                ]);

                if ($lockedClaim->lost_item_id) {
                    Item::query()
                        ->whereKey($lockedClaim->lost_item_id)
                        ->where('lifecycle_status', ItemLifecycleStatus::Matched->value)
                        ->update(['lifecycle_status' => ItemLifecycleStatus::Searching->value]);
                }

                $lockedClaim->user->notify(new ClaimReviewedNotification($lockedClaim->load('item')));
            }

            $this->activityLog->log(
                $actor,
                'claim.cancelled',
                $lockedClaim,
                "{$actor->name} membatalkan klaim #{$lockedClaim->id} untuk barang \"{$lockedItem->name}\".",
            );

            return $lockedClaim->fresh();
        });
    }
}
