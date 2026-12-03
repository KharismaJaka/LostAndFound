<?php

use App\Enums\ClaimStatus;
use App\Enums\ItemLifecycleStatus;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('user cannot claim unreceived item, lost item, own found item, or submit duplicate active claim', function () {
    $finder = User::factory()->create();
    $claimant = User::factory()->create();

    $awaitingItem = Item::factory()->found()->approved()->create(['user_id' => $finder->id]);
    $lostItem = Item::factory()->lost()->approved()->create(['user_id' => $finder->id]);
    $storedItem = Item::factory()->stored()->create(['user_id' => $finder->id]);

    // Cannot claim awaiting_deposit item
    $this->actingAs($claimant)
        ->post(route('user.claims.store', $awaitingItem), [
            'ownership_description' => 'Ini milik saya dengan ciri khusus tertentu.',
        ])
        ->assertForbidden();

    // Cannot claim lost item
    $this->actingAs($claimant)
        ->post(route('user.claims.store', $lostItem), [
            'ownership_description' => 'Ini milik saya dengan ciri khusus tertentu.',
        ])
        ->assertForbidden();

    // Cannot claim own found item
    $this->actingAs($finder)
        ->post(route('user.claims.store', $storedItem), [
            'ownership_description' => 'Ini milik saya dengan ciri khusus tertentu.',
        ])
        ->assertForbidden();

    // Valid first claim succeeds
    Storage::fake('local');
    $this->actingAs($claimant)
        ->post(route('user.claims.store', $storedItem), [
            'ownership_description' => 'Memiliki stiker fakultas di bagian belakang casing.',
            'evidences' => [UploadedFile::fake()->image('bukti.png')],
        ])
        ->assertRedirect();

    expect(Claim::query()->where('item_id', $storedItem->id)->where('user_id', $claimant->id)->count())->toBe(1);

    // Duplicate active claim rejected
    $this->actingAs($claimant)
        ->post(route('user.claims.store', $storedItem), [
            'ownership_description' => 'Mengajukan klaim kedua secara berulang.',
        ])
        ->assertSessionHas('error');

    expect(Claim::query()->where('item_id', $storedItem->id)->where('user_id', $claimant->id)->count())->toBe(1);
});

test('satpam claim approval rejects competing claims and completes full handover and confirmation flow', function () {
    $finder = User::factory()->create();
    $claimant1 = User::factory()->create();
    $claimant2 = User::factory()->create();
    $satpam = User::factory()->satpam()->create();

    $lostLinked = Item::factory()->lost()->approved()->create(['user_id' => $claimant1->id]);
    $storedItem = Item::factory()->stored()->create(['user_id' => $finder->id]);

    // Handover cannot happen before an approved claim exists
    $claim1 = Claim::factory()->create([
        'item_id' => $storedItem->id,
        'user_id' => $claimant1->id,
        'lost_item_id' => $lostLinked->id,
    ]);
    $claim2 = Claim::factory()->create([
        'item_id' => $storedItem->id,
        'user_id' => $claimant2->id,
    ]);

    $this->actingAs($satpam)
        ->post(route('satpam.handovers.store', $claim1))
        ->assertForbidden();

    // Satpam approves claim1 -> item becomes awaiting_pickup, claim2 auto-rejected!
    $this->actingAs($satpam)
        ->post(route('satpam.claims.review', $claim1), [
            'decision' => 'approve',
            'pickup_information' => 'Ambil di Pos Utama pukul 09.00 WIB.',
        ])
        ->assertRedirect(route('satpam.claims.show', $claim1));

    expect($claim1->fresh()->status)->toBe(ClaimStatus::Approved)
        ->and($claim2->fresh()->status)->toBe(ClaimStatus::Rejected)
        ->and($storedItem->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::AwaitingPickup)
        ->and($lostLinked->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Matched);

    // Satpam records handover -> item becomes handed_over (not returned yet!)
    $this->actingAs($satpam)
        ->post(route('satpam.handovers.store', $claim1), ['notes' => 'KTM diverifikasi.'])
        ->assertRedirect(route('satpam.handovers.index'));

    expect($storedItem->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::HandedOver)
        ->and($claim1->fresh()->status)->toBe(ClaimStatus::Approved);

    // Wrong user cannot confirm receipt
    $this->actingAs($claimant2)
        ->post(route('user.claims.confirm', $claim1))
        ->assertForbidden();

    // Rightful recipient confirms receipt -> claim completed, item returned, lost item resolved!
    $this->actingAs($claimant1)
        ->post(route('user.claims.confirm', $claim1))
        ->assertRedirect(route('user.claims.show', $claim1));

    expect($claim1->fresh()->status)->toBe(ClaimStatus::Completed)
        ->and($storedItem->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Returned)
        ->and($lostLinked->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Resolved);

    // Returned item cannot be claimed again
    $this->actingAs($claimant2)
        ->post(route('user.claims.store', $storedItem), [
            'ownership_description' => 'Mencoba klaim ulang barang selesai.',
        ])
        ->assertForbidden();
});

test('satpam can reject a claim with mandatory reason', function () {
    $satpam = User::factory()->satpam()->create();
    $claim = Claim::factory()->create();

    $this->actingAs($satpam)
        ->post(route('satpam.claims.review', $claim), [
            'decision' => 'reject',
            'rejection_reason' => 'Bukti tidak sesuai dengan ciri barang.',
        ])
        ->assertRedirect(route('satpam.claims.show', $claim));

    expect($claim->fresh()->status)->toBe(ClaimStatus::Rejected)
        ->and($claim->fresh()->rejection_reason)->toBe('Bukti tidak sesuai dengan ciri barang.');
});

test('one lost report cannot have two approved claims simultaneously for different found items', function () {
    $finder1 = User::factory()->create();
    $finder2 = User::factory()->create();
    $claimant = User::factory()->create();
    $satpam = User::factory()->satpam()->create();

    $lostItem = Item::factory()->lost()->approved()->create(['user_id' => $claimant->id]);
    $found1 = Item::factory()->stored()->create(['user_id' => $finder1->id]);
    $found2 = Item::factory()->stored()->create(['user_id' => $finder2->id]);

    $claim1 = Claim::factory()->create([
        'item_id' => $found1->id,
        'user_id' => $claimant->id,
        'lost_item_id' => $lostItem->id,
    ]);
    $claim2 = Claim::factory()->create([
        'item_id' => $found2->id,
        'user_id' => $claimant->id,
        'lost_item_id' => $lostItem->id,
    ]);

    // Approving claim1 matches lostItem and auto-rejects competing claim2 linked to same lostItem
    $this->actingAs($satpam)
        ->post(route('satpam.claims.review', $claim1), [
            'decision' => 'approve',
            'pickup_information' => 'Ambil di Pos Utama.',
        ])
        ->assertRedirect(route('satpam.claims.show', $claim1));

    expect($lostItem->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Matched)
        ->and($claim2->fresh()->status)->toBe(ClaimStatus::Rejected);
});

test('satpam can follow up handover dispute without faking user receipt confirmation', function () {
    $claimant = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $storedItem = Item::factory()->stored()->create();

    $claim = Claim::factory()->create([
        'item_id' => $storedItem->id,
        'user_id' => $claimant->id,
    ]);

    $this->actingAs($satpam)
        ->post(route('satpam.claims.review', $claim), [
            'decision' => 'approve',
            'pickup_information' => 'Pos Utama.',
        ])->assertRedirect();

    $this->actingAs($satpam)
        ->post(route('satpam.handovers.store', $claim), ['notes' => 'Diserahkan.'])
        ->assertRedirect();

    // User reports dispute
    $this->actingAs($claimant)
        ->post(route('user.claims.dispute', $claim), [
            'dispute_reason' => 'Charger laptop tidak ada di dalam tas saat dicek.',
        ])->assertRedirect();

    $handover = $claim->fresh()->handover;
    expect($handover->isDisputed())->toBeTrue();

    // Satpam resolves dispute with notes, WITHOUT faking recipient_confirmed_at
    $this->actingAs($satpam)
        ->post(route('satpam.handovers.resolve-dispute', $handover), [
            'resolution_notes' => 'Charger ditemukan di loker terpisah dan telah diserahkan susulan.',
        ])->assertRedirect(route('satpam.handovers.index'));

    $handover->refresh();
    expect($handover->dispute_resolved_at)->not->toBeNull()
        ->and($handover->dispute_resolved_by)->toBe($satpam->id)
        ->and($handover->recipient_confirmed_at)->toBeNull()
        ->and($claim->fresh()->status)->toBe(ClaimStatus::Approved);

    // User then confirms receipt
    $this->actingAs($claimant)
        ->post(route('user.claims.confirm', $claim))
        ->assertRedirect();

    expect($claim->fresh()->status)->toBe(ClaimStatus::Completed)
        ->and($storedItem->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Returned);
});
