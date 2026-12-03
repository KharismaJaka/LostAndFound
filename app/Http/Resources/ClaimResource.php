<?php

namespace App\Http\Resources;

use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Claim
 */
class ClaimResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'item_id' => $this->item_id,
            'lost_item_id' => $this->lost_item_id,
            'ownership_description' => $this->ownership_description,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'pickup_information' => $this->pickup_information,
            'rejection_reason' => $this->rejection_reason,
            'reviewed_at' => $this->reviewed_at?->toIso8601String(),
            'item' => new ItemResource($this->whenLoaded('item')),
            'claimant' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
            'evidences' => $this->whenLoaded('evidences', fn () => $this->evidences->map(fn ($e) => [
                'id' => $e->id,
                'original_name' => $e->original_name,
                'download_url' => route('evidences.download', $e),
            ])),
            'handover' => $this->whenLoaded('handover', fn () => $this->handover ? [
                'id' => $this->handover->id,
                'handed_over_at' => $this->handover->handed_over_at?->toIso8601String(),
                'recipient_confirmed_at' => $this->handover->recipient_confirmed_at?->toIso8601String(),
                'disputed_at' => $this->handover->disputed_at?->toIso8601String(),
                'dispute_reason' => $this->handover->dispute_reason,
                'dispute_resolved_at' => $this->handover->dispute_resolved_at?->toIso8601String(),
                'dispute_resolution_notes' => $this->handover->dispute_resolution_notes,
                'notes' => $this->handover->notes,
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
