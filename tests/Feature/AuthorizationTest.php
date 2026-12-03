<?php

use App\Enums\ItemLifecycleStatus;
use App\Models\Claim;
use App\Models\ClaimEvidence;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('user cannot access admin or satpam dashboards', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($user)->get(route('satpam.dashboard'))->assertForbidden();
});

test('satpam cannot access admin user management', function () {
    $satpam = User::factory()->satpam()->create();

    $this->actingAs($satpam)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($satpam)->post(route('admin.satpam.store'), [])->assertForbidden();
});

test('user cannot edit another users report', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $item = Item::factory()->lost()->create(['user_id' => $owner->id]);

    $this->actingAs($otherUser)
        ->get(route('user.reports.edit', $item))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->put(route('user.reports.update', $item), [
            'category_id' => $item->category_id,
            'location_id' => $item->location_id,
            'name' => 'Hijacked',
            'description' => 'Attempted unauthorized modification.',
            'event_date' => now()->toDateString(),
        ])
        ->assertForbidden();
});

test('user cannot approve their own claim', function () {
    $user = User::factory()->create();
    $claim = Claim::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('satpam.claims.review', $claim), [
            'decision' => 'approve',
            'pickup_information' => 'Self approved attempt',
        ])
        ->assertForbidden();
});

test('private claim evidence is protected from unauthorized users and accessible to claimant and satpam', function () {
    Storage::fake('local');

    $claimant = User::factory()->create();
    $stranger = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $claim = Claim::factory()->create(['user_id' => $claimant->id]);

    $path = "claim-evidences/{$claim->id}/bukti.pdf";
    Storage::disk('local')->put($path, 'secret-evidence-bytes');

    $evidence = ClaimEvidence::create([
        'claim_id' => $claim->id,
        'file_path' => $path,
        'original_name' => 'bukti.pdf',
    ]);

    $this->actingAs($stranger)
        ->get(route('evidences.download', $evidence))
        ->assertForbidden();

    $this->actingAs($claimant)
        ->get(route('evidences.download', $evidence))
        ->assertOk();

    $this->actingAs($satpam)
        ->get(route('evidences.download', $evidence))
        ->assertOk();
});

test('secret details of found item are hidden from other public users', function () {
    $finder = User::factory()->create();
    $publicUser = User::factory()->create();
    $satpam = User::factory()->satpam()->create();

    $item = Item::factory()->stored()->create([
        'user_id' => $finder->id,
        'lifecycle_status' => ItemLifecycleStatus::Stored,
        'secret_details' => 'RAHASIA-STIKER-MERAH-999',
    ]);

    $this->actingAs($publicUser)
        ->get(route('items.show', $item))
        ->assertOk()
        ->assertDontSee('RAHASIA-STIKER-MERAH-999');

    $this->actingAs($satpam)
        ->get(route('items.show', $item))
        ->assertOk()
        ->assertSee('RAHASIA-STIKER-MERAH-999');
});
