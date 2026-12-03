<?php

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use App\Services\StatisticsService;

test('statistics service separates returned found items, resolved lost items, self-resolved lost items, and completed claims without double counting', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->create();
    $finder = User::factory()->create();

    // 1. Found item returned + linked lost item resolved (1 returned found, 1 matched lost, 1 completed claim)
    $linkedLost = Item::factory()->lost()->approved()->create([
        'user_id' => $owner->id,
        'lifecycle_status' => ItemLifecycleStatus::Resolved,
    ]);
    $returnedFound = Item::factory()->stored()->create([
        'user_id' => $finder->id,
        'lifecycle_status' => ItemLifecycleStatus::Returned,
    ]);
    Claim::factory()->create([
        'item_id' => $returnedFound->id,
        'user_id' => $owner->id,
        'lost_item_id' => $linkedLost->id,
        'status' => ClaimStatus::Completed,
    ]);

    // 2. Self-resolved lost item (0 additional found items, +1 self-resolved lost)
    Item::factory()->lost()->approved()->create([
        'user_id' => $owner->id,
        'lifecycle_status' => ItemLifecycleStatus::Resolved,
    ]);

    $stats = app(StatisticsService::class)->adminSummary();

    expect($stats['returned_found_items'])->toBe(1)
        ->and($stats['resolved_lost_items'])->toBe(2)
        ->and($stats['matched_resolved_lost_items'])->toBe(1)
        ->and($stats['self_resolved_lost_items'])->toBe(1)
        ->and($stats['completed_claims'])->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk();
});
