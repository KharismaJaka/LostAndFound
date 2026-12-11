<?php

namespace App\Http\Resources;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Item
 */
class ItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $canViewSecret = $user !== null && Gate::forUser($user)->allows('viewSecretDetails', $this->resource);

        return [
            'id' => $this->id,
            'inventory_code' => $this->inventory_code,
            'type' => $this->type?->value,
            'type_label' => $this->type?->label(),
            'name' => $this->name,
            'description' => $this->description,
            'secret_details' => $this->when($canViewSecret, $this->secret_details),
            'event_date' => $this->event_date?->toDateString(),
            'verification_status' => $this->verification_status?->value,
            'verification_status_label' => $this->verification_status?->label(),
            'lifecycle_status' => $this->lifecycle_status?->value,
            'lifecycle_status_label' => $this->lifecycle_status?->label(),
            'rejection_reason' => $this->when($canViewSecret, $this->rejection_reason),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ]),
            'location' => $this->whenLoaded('location', fn () => [
                'id' => $this->location->id,
                'name' => $this->location->name,
            ]),
            'latitude' => $this->latitude !== null ? (float) $this->latitude : null,
            'longitude' => $this->longitude !== null ? (float) $this->longitude : null,
            'location_detail' => $this->location_detail,
            'storage_location' => $this->whenLoaded('storageLocation', fn () => $this->storageLocation ? [
                'id' => $this->storageLocation->id,
                'name' => $this->storageLocation->name,
            ] : null),
            'reporter' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => Storage::disk('public')->url($img->image_path),
            ])),
            'received_at' => $this->received_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
