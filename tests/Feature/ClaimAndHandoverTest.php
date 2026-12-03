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
