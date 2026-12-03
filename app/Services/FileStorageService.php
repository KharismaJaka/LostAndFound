<?php

namespace App\Services;

use App\Models\Claim;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileStorageService
{
    /**
     * @param  array<int, UploadedFile>  $files
     */
    public function storeItemImages(Item $item, array $files): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("item-images/{$item->id}", 'public');

            $item->images()->create([
                'image_path' => $path,
            ]);
        }
    }

    public function deleteItemImage(ItemImage $image): void
    {
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();
    }

    /**
     * Store claim evidences on private 'local' disk (not publicly accessible).
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function storeClaimEvidences(Claim $claim, array $files): void
    {
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store("claim-evidences/{$claim->id}", 'local');

            $claim->evidences()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }
    }

    public function storeProfilePhoto(User $user, UploadedFile $file): string
    {
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        return $file->store('profile-photos', 'public');
    }
}
