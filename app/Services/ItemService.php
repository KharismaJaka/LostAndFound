<?php

namespace App\Services;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Exceptions\DomainException;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\StorageLocation;
use App\Models\User;
use App\Notifications\ItemReceivedNotification;
use App\Notifications\ItemVerifiedNotification;
use App\Notifications\NewItemSubmittedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class ItemService
{
    public function __construct(
        private ActivityLogService $activityLog,
        private FileStorageService $fileStorage,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $images
     */
    public function createReport(User $reporter, array $data, array $images = []): Item
    {
        $type = ItemType::from($data['type']);

        if ($reporter->isSatpam() && $type !== ItemType::Found) {
            throw new DomainException('Satpam hanya dapat membuat laporan penemuan langsung.');
        }

        return DB::transaction(function () use ($reporter, $type, $data, $images): Item {
            $isDirectSatpamFound = $reporter->isSatpam() && $type === ItemType::Found;
            $hasStorageLocation = $isDirectSatpamFound && ! empty($data['storage_location_id']);

            $verificationStatus = $isDirectSatpamFound
                ? VerificationStatus::Approved
                : VerificationStatus::Pending;

            $lifecycleStatus = match (true) {
                $type === ItemType::Lost => ItemLifecycleStatus::Searching,
                $hasStorageLocation => ItemLifecycleStatus::Stored,
                default => ItemLifecycleStatus::AwaitingDeposit,
            };

            $item = Item::create([
                'user_id' => $reporter->id,
                'category_id' => $data['category_id'],
                'location_id' => $data['location_id'],
                'storage_location_id' => $hasStorageLocation ? $data['storage_location_id'] : null,
                'inventory_code' => $hasStorageLocation ? $this->generateUniqueInventoryCode($data['inventory_code'] ?? null) : null,
                'type' => $type,
                'name' => $data['name'],
                'description' => $data['description'],
                'secret_details' => $data['secret_details'] ?? null,
                'event_date' => $data['event_date'],
                'verification_status' => $verificationStatus,
                'lifecycle_status' => $lifecycleStatus,
                'verified_by' => $isDirectSatpamFound ? $reporter->id : null,
                'verified_at' => $isDirectSatpamFound ? now() : null,
                'received_by' => $hasStorageLocation ? $reporter->id : null,
                'received_at' => $hasStorageLocation ? now() : null,
            ]);

            if (! empty($images)) {
                $this->fileStorage->storeItemImages($item, $images);
            }

            $this->activityLog->log(
                $reporter,
                'item.created',
                $item,
                "{$reporter->name} membuat {$type->label()}: \"{$item->name}\".",
                ['type' => $type->value, 'direct_satpam' => $isDirectSatpamFound],
            );

            if (! $isDirectSatpamFound) {
                $satpams = User::query()->role(UserRole::Satpam)->active()->get();
                if ($satpams->isNotEmpty()) {
                    Notification::send($satpams, new NewItemSubmittedNotification($item));
                }
            }

            return $item->load(['category', 'location', 'storageLocation', 'images']);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $newImages
     * @param  array<int, int>  $removeImageIds
     */
    public function updateReport(Item $item, User $actor, array $data, array $newImages = [], array $removeImageIds = []): Item
    {
        if ($item->user_id !== $actor->id) {
            throw new DomainException('Anda tidak memiliki izin mengubah laporan ini.', 403);
        }

        if (! $item->isEditableByOwner()) {
            throw new DomainException('Laporan tidak dapat diubah karena sudah diproses atau terikat transaksi aktif.');
        }

        return DB::transaction(function () use ($item, $actor, $data, $newImages, $removeImageIds): Item {
            $item->update([
                'category_id' => $data['category_id'] ?? $item->category_id,
                'location_id' => $data['location_id'] ?? $item->location_id,
                'name' => $data['name'] ?? $item->name,
                'description' => $data['description'] ?? $item->description,
                'secret_details' => array_key_exists('secret_details', $data) ? $data['secret_details'] : $item->secret_details,
                'event_date' => $data['event_date'] ?? $item->event_date,
            ]);

            if (! empty($removeImageIds)) {
                $imagesToRemove = ItemImage::query()
                    ->where('item_id', $item->id)
                    ->whereIn('id', $removeImageIds)
                    ->get();

                foreach ($imagesToRemove as $img) {
                    $this->fileStorage->deleteItemImage($img);
                }
            }

            if (! empty($newImages)) {
                $this->fileStorage->storeItemImages($item, $newImages);
            }

            $this->activityLog->log(
                $actor,
                'item.updated',
                $item,
                "{$actor->name} memperbarui laporan \"{$item->name}\".",
            );

            return $item->fresh(['category', 'location', 'images']);
        });
    }

    public function cancelReport(Item $item, User $actor): Item
    {
        if ($item->user_id !== $actor->id) {
            throw new DomainException('Anda tidak memiliki izin membatalkan laporan ini.', 403);
        }

        if (! $item->isCancellableByOwner()) {
            throw new DomainException('Laporan tidak dapat dibatalkan pada status saat ini.');
        }

        return DB::transaction(function () use ($item, $actor): Item {
            $item->update([
                'lifecycle_status' => ItemLifecycleStatus::Cancelled,
            ]);

            $this->activityLog->log(
                $actor,
                'item.cancelled',
                $item,
                "{$actor->name} membatalkan laporan \"{$item->name}\".",
            );

            return $item->fresh();
        });
    }

    public function resolveLostItemSelf(Item $item, User $actor): Item
    {
        if ($item->user_id !== $actor->id) {
            throw new DomainException('Anda tidak memiliki izin menyelesaikan laporan ini.', 403);
        }

        if (! $item->isLost() || $item->verification_status !== VerificationStatus::Approved || $item->lifecycle_status !== ItemLifecycleStatus::Searching) {
            throw new DomainException('Hanya laporan kehilangan aktif yang sedang dicari yang dapat ditandai selesai mandiri.');
        }

        $hasActiveClaim = $item->linkedClaims()
            ->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value])
            ->exists();

        if ($hasActiveClaim) {
            throw new DomainException('Laporan kehilangan sudah terhubung dengan klaim aktif.');
        }

        return DB::transaction(function () use ($item, $actor): Item {
            $item->update([
                'lifecycle_status' => ItemLifecycleStatus::Resolved,
            ]);

            $this->activityLog->log(
                $actor,
                'item.resolved_self',
                $item,
                "{$actor->name} menandai laporan kehilangan \"{$item->name}\" telah ditemukan secara mandiri.",
            );

            return $item->fresh();
        });
    }

    public function verifyItem(Item $item, User $satpam, bool $approve, ?string $rejectionReason = null): Item
    {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat memverifikasi laporan barang.', 403);
        }

        if ($item->verification_status !== VerificationStatus::Pending) {
            throw new DomainException('Laporan ini sudah diverifikasi sebelumnya.');
        }

        if (! $approve && blank($rejectionReason)) {
            throw new DomainException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($item, $satpam, $approve, $rejectionReason): Item {
            $item->update([
                'verification_status' => $approve ? VerificationStatus::Approved : VerificationStatus::Rejected,
                'verified_by' => $satpam->id,
                'verified_at' => now(),
                'rejection_reason' => $approve ? null : $rejectionReason,
            ]);

            $action = $approve ? 'item.verified_approved' : 'item.verified_rejected';
            $desc = $approve
                ? "Satpam {$satpam->name} menyetujui laporan \"{$item->name}\"."
                : "Satpam {$satpam->name} menolak laporan \"{$item->name}\". Alasan: {$rejectionReason}";

            $this->activityLog->log($satpam, $action, $item, $desc);

            $item->user->notify(new ItemVerifiedNotification($item));

            return $item->fresh();
        });
    }

    public function receivePhysicalItem(Item $item, User $satpam, int $storageLocationId, ?string $inventoryCode = null): Item
    {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat mencatat penerimaan fisik barang.', 403);
        }

        if (! $item->isFound()) {
            throw new DomainException('Penerimaan fisik hanya berlaku untuk barang temuan.');
        }

        if ($item->verification_status !== VerificationStatus::Approved) {
            throw new DomainException('Laporan barang temuan harus disetujui terlebih dahulu sebelum diterima secara fisik.');
        }

        if ($item->lifecycle_status !== ItemLifecycleStatus::AwaitingDeposit) {
            throw new DomainException('Barang temuan tidak sedang menunggu penyerahan fisik.');
        }

        $storage = StorageLocation::query()->active()->find($storageLocationId);
        if (! $storage) {
            throw new DomainException('Lokasi penyimpanan tidak valid atau tidak aktif.');
        }

        return DB::transaction(function () use ($item, $satpam, $storage, $inventoryCode): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if ($lockedItem->lifecycle_status !== ItemLifecycleStatus::AwaitingDeposit) {
                throw new DomainException('Barang temuan sudah diterima sebelumnya.', 409);
            }

            $code = $this->generateUniqueInventoryCode($inventoryCode);

            $lockedItem->update([
                'storage_location_id' => $storage->id,
                'inventory_code' => $code,
                'received_by' => $satpam->id,
                'received_at' => now(),
                'lifecycle_status' => ItemLifecycleStatus::Stored,
            ]);

            $this->activityLog->log(
                $satpam,
                'item.received',
                $lockedItem,
                "Satpam {$satpam->name} menerima fisik barang \"{$lockedItem->name}\" (Kode: {$code}) di {$storage->name}.",
            );

            $lockedItem->load('storageLocation');
            $lockedItem->user->notify(new ItemReceivedNotification($lockedItem));

            return $lockedItem->fresh(['storageLocation', 'category', 'location']);
        });
    }

    private function generateUniqueInventoryCode(?string $preferred = null): string
    {
        if (filled($preferred)) {
            $clean = Str::upper(trim($preferred));
            if (Item::query()->where('inventory_code', $clean)->exists()) {
                throw new DomainException("Kode inventaris {$clean} sudah digunakan.");
            }

            return $clean;
        }

        do {
            $code = 'LF-'.now()->format('Ym').'-'.Str::upper(Str::random(5));
        } while (Item::query()->where('inventory_code', $code)->exists());

        return $code;
    }
}
