<?php

namespace App\Services;

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Exceptions\DomainException;
use App\Models\Claim;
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
                'latitude' => isset($data['latitude']) ? round((float) $data['latitude'], 6) : null,
                'longitude' => isset($data['longitude']) ? round((float) $data['longitude'], 6) : null,
                'location_detail' => filled($data['location_detail'] ?? null) ? trim((string) $data['location_detail']) : null,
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

        return DB::transaction(function () use ($item, $actor, $data, $newImages, $removeImageIds): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if ($lockedItem->isCancelled()) {
                throw new DomainException('Laporan yang sudah dibatalkan tidak dapat diubah.');
            }

            if (! $lockedItem->isEditableByOwner()) {
                throw new DomainException('Laporan tidak dapat diubah karena sudah diproses atau terikat transaksi aktif.');
            }

            $newCategoryId = (int) ($data['category_id'] ?? $lockedItem->category_id);
            $newLocationId = (int) ($data['location_id'] ?? $lockedItem->location_id);
            $newLatitude = array_key_exists('latitude', $data)
                ? ($data['latitude'] !== null && $data['latitude'] !== '' ? round((float) $data['latitude'], 6) : null)
                : ($lockedItem->latitude !== null ? round((float) $lockedItem->latitude, 6) : null);
            $newLongitude = array_key_exists('longitude', $data)
                ? ($data['longitude'] !== null && $data['longitude'] !== '' ? round((float) $data['longitude'], 6) : null)
                : ($lockedItem->longitude !== null ? round((float) $lockedItem->longitude, 6) : null);

            if (($newLatitude === null) xor ($newLongitude === null)) {
                throw new DomainException('Latitude dan longitude harus diisi sebagai satu pasangan koordinat.');
            }

            $newLocationDetail = array_key_exists('location_detail', $data)
                ? (filled($data['location_detail']) ? trim((string) $data['location_detail']) : null)
                : $lockedItem->location_detail;
            $newName = (string) ($data['name'] ?? $lockedItem->name);
            $newDescription = (string) ($data['description'] ?? $lockedItem->description);
            $newSecretDetails = array_key_exists('secret_details', $data) ? $data['secret_details'] : $lockedItem->secret_details;
            $newEventDate = (string) ($data['event_date'] ?? $lockedItem->event_date->toDateString());

            $removedImagesCount = 0;
            $imagesToRemove = collect();
            if (! empty($removeImageIds)) {
                $imagesToRemove = ItemImage::query()
                    ->where('item_id', $lockedItem->id)
                    ->whereIn('id', $removeImageIds)
                    ->get();
                $removedImagesCount = $imagesToRemove->count();
            }

            $oldLatFormatted = $lockedItem->latitude !== null ? number_format((float) $lockedItem->latitude, 6, '.', '') : null;
            $newLatFormatted = $newLatitude !== null ? number_format($newLatitude, 6, '.', '') : null;
            $oldLngFormatted = $lockedItem->longitude !== null ? number_format((float) $lockedItem->longitude, 6, '.', '') : null;
            $newLngFormatted = $newLongitude !== null ? number_format($newLongitude, 6, '.', '') : null;

            $importantChanged = $lockedItem->name !== $newName
                || (int) $lockedItem->category_id !== $newCategoryId
                || (int) $lockedItem->location_id !== $newLocationId
                || $oldLatFormatted !== $newLatFormatted
                || $oldLngFormatted !== $newLngFormatted
                || ($lockedItem->location_detail ?? null) !== ($newLocationDetail ?? null)
                || $lockedItem->description !== $newDescription
                || ($lockedItem->secret_details ?? null) !== ($newSecretDetails ?? null)
                || $lockedItem->event_date->toDateString() !== $newEventDate
                || ! empty($newImages)
                || $removedImagesCount > 0;

            $wasApproved = $lockedItem->verification_status === VerificationStatus::Approved;
            $requiresReverification = $wasApproved && $importantChanged;

            $attributes = [
                'category_id' => $newCategoryId,
                'location_id' => $newLocationId,
                'latitude' => $newLatitude,
                'longitude' => $newLongitude,
                'location_detail' => $newLocationDetail,
                'name' => $newName,
                'description' => $newDescription,
                'secret_details' => $newSecretDetails,
                'event_date' => $newEventDate,
            ];

            if ($requiresReverification) {
                $attributes['verification_status'] = VerificationStatus::Pending;
                $attributes['verified_by'] = null;
                $attributes['verified_at'] = null;
                $attributes['rejection_reason'] = null;
            }

            $lockedItem->update($attributes);

            foreach ($imagesToRemove as $img) {
                $this->fileStorage->deleteItemImage($img);
            }

            if (! empty($newImages)) {
                $this->fileStorage->storeItemImages($lockedItem, $newImages);
            }

            if ($requiresReverification) {
                $this->activityLog->log(
                    $actor,
                    'item.updated_reverification',
                    $lockedItem,
                    "{$actor->name} mengubah informasi penting pada laporan \"{$lockedItem->name}\", sehingga memerlukan verifikasi ulang Satpam.",
                );

                $satpams = User::query()->role(UserRole::Satpam)->active()->get();
                if ($satpams->isNotEmpty()) {
                    Notification::send($satpams, new NewItemSubmittedNotification($lockedItem, isRevision: true));
                }
            } else {
                $this->activityLog->log(
                    $actor,
                    'item.updated',
                    $lockedItem,
                    "{$actor->name} memperbarui laporan \"{$lockedItem->name}\".",
                );
            }

            return $lockedItem->fresh(['category', 'location', 'images']);
        });
    }

    public function cancelReport(Item $item, User $actor): Item
    {
        if ($item->user_id !== $actor->id) {
            throw new DomainException('Anda tidak memiliki izin membatalkan laporan ini.', 403);
        }

        return DB::transaction(function () use ($item, $actor): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $lockedItem->isCancellableByOwner()) {
                throw new DomainException('Laporan tidak dapat dibatalkan pada status saat ini.');
            }

            $lockedItem->update([
                'lifecycle_status' => ItemLifecycleStatus::Cancelled,
            ]);

            if ($lockedItem->isLost()) {
                Claim::query()
                    ->where('lost_item_id', $lockedItem->id)
                    ->where('status', ClaimStatus::Pending->value)
                    ->update(['lost_item_id' => null]);
            }

            $this->activityLog->log(
                $actor,
                'item.cancelled',
                $lockedItem,
                "{$actor->name} membatalkan laporan \"{$lockedItem->name}\".",
            );

            return $lockedItem->fresh();
        });
    }

    public function resolveLostItemSelf(Item $item, User $actor): Item
    {
        if ($item->user_id !== $actor->id) {
            throw new DomainException('Anda tidak memiliki izin menyelesaikan laporan ini.', 403);
        }

        return DB::transaction(function () use ($item, $actor): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $lockedItem->isLost() || $lockedItem->verification_status !== VerificationStatus::Approved || $lockedItem->lifecycle_status !== ItemLifecycleStatus::Searching) {
                throw new DomainException('Hanya laporan kehilangan aktif yang sedang dicari yang dapat ditandai selesai mandiri.');
            }

            $hasActiveClaim = $lockedItem->linkedClaims()
                ->whereIn('status', [ClaimStatus::Approved->value, ClaimStatus::Completed->value])
                ->exists();

            if ($hasActiveClaim) {
                throw new DomainException('Laporan kehilangan sudah terhubung dengan klaim aktif.');
            }

            $lockedItem->update([
                'lifecycle_status' => ItemLifecycleStatus::Resolved,
            ]);

            Claim::query()
                ->where('lost_item_id', $lockedItem->id)
                ->where('status', ClaimStatus::Pending->value)
                ->update(['lost_item_id' => null]);

            $this->activityLog->log(
                $actor,
                'item.resolved_self',
                $lockedItem,
                "{$actor->name} menandai laporan kehilangan \"{$lockedItem->name}\" telah ditemukan secara mandiri.",
            );

            return $lockedItem->fresh();
        });
    }

    public function verifyItem(Item $item, User $satpam, bool $approve, ?string $rejectionReason = null): Item
    {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat memverifikasi laporan barang.', 403);
        }

        if (! $approve && blank($rejectionReason)) {
            throw new DomainException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($item, $satpam, $approve, $rejectionReason): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if ($lockedItem->isCancelled()) {
                throw new DomainException('Laporan yang sudah dibatalkan tidak dapat diverifikasi.');
            }

            if ($lockedItem->verification_status !== VerificationStatus::Pending) {
                throw new DomainException('Laporan ini sudah diverifikasi sebelumnya.');
            }

            $lockedItem->update([
                'verification_status' => $approve ? VerificationStatus::Approved : VerificationStatus::Rejected,
                'verified_by' => $satpam->id,
                'verified_at' => now(),
                'rejection_reason' => $approve ? null : $rejectionReason,
            ]);

            $action = $approve ? 'item.verified_approved' : 'item.verified_rejected';
            $desc = $approve
                ? "Satpam {$satpam->name} menyetujui laporan \"{$lockedItem->name}\"."
                : "Satpam {$satpam->name} menolak laporan \"{$lockedItem->name}\". Alasan: {$rejectionReason}";

            $this->activityLog->log($satpam, $action, $lockedItem, $desc);

            $lockedItem->user->notify(new ItemVerifiedNotification($lockedItem));

            return $lockedItem->fresh();
        });
    }

    public function receivePhysicalItem(Item $item, User $satpam, int $storageLocationId, ?string $inventoryCode = null): Item
    {
        if (! $satpam->isSatpam()) {
            throw new DomainException('Hanya Satpam yang dapat mencatat penerimaan fisik barang.', 403);
        }

        $storage = StorageLocation::query()->active()->find($storageLocationId);
        if (! $storage) {
            throw new DomainException('Lokasi penyimpanan tidak valid atau tidak aktif.');
        }

        return DB::transaction(function () use ($item, $satpam, $storage, $inventoryCode): Item {
            $lockedItem = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $lockedItem->isFound()) {
                throw new DomainException('Penerimaan fisik hanya berlaku untuk barang temuan.');
            }

            if ($lockedItem->isCancelled()) {
                throw new DomainException('Barang temuan yang sudah dibatalkan tidak dapat diterima secara fisik.');
            }

            if ($lockedItem->verification_status !== VerificationStatus::Approved) {
                throw new DomainException('Laporan barang temuan harus disetujui terlebih dahulu sebelum diterima secara fisik.');
            }

            if ($lockedItem->lifecycle_status !== ItemLifecycleStatus::AwaitingDeposit) {
                throw new DomainException('Barang temuan tidak sedang menunggu penyerahan fisik.', 409);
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
