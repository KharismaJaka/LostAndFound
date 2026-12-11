<?php

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('user can report lost and found items with valid image upload', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $category = Category::factory()->create();
    $location = Location::factory()->create();

    $lostRes = $this->actingAs($user)->post(route('user.reports.store'), [
        'type' => 'lost',
        'category_id' => $category->id,
        'location_id' => $location->id,
        'latitude' => -5.364920,
        'longitude' => 105.243180,
        'location_detail' => 'Ruang baca lantai 2',
        'name' => 'Dompet Hilang',
        'description' => 'Dompet warna hitam tertinggal di ruang kelas.',
        'event_date' => now()->toDateString(),
        'images' => [UploadedFile::fake()->image('dompet.jpg')],
    ]);

    $lostItem = Item::query()->where('name', 'Dompet Hilang')->firstOrFail();
    $lostRes->assertRedirect(route('items.show', $lostItem));
    expect($lostItem->type)->toBe(ItemType::Lost)
        ->and($lostItem->verification_status)->toBe(VerificationStatus::Pending)
        ->and($lostItem->lifecycle_status)->toBe(ItemLifecycleStatus::Searching)
        ->and((float) $lostItem->latitude)->toBe(-5.36492)
        ->and((float) $lostItem->longitude)->toBe(105.24318)
        ->and($lostItem->images)->toHaveCount(1);

    $this->actingAs($user)->post(route('user.reports.store'), [
        'type' => 'found',
        'category_id' => $category->id,
        'location_id' => $location->id,
        'latitude' => -5.365410,
        'longitude' => 105.242795,
        'name' => 'Jam Tangan Temuan',
        'description' => 'Jam tangan ditemukan di meja kantin kampus.',
        'event_date' => now()->toDateString(),
    ])->assertRedirect();

    $foundItem = Item::query()->where('name', 'Jam Tangan Temuan')->firstOrFail();
    expect($foundItem->type)->toBe(ItemType::Found)
        ->and($foundItem->lifecycle_status)->toBe(ItemLifecycleStatus::AwaitingDeposit);
});

test('invalid input and invalid uploaded file types are rejected', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $location = Location::factory()->create();

    $this->actingAs($user)->post(route('user.reports.store'), [
        'type' => 'invalid_type',
        'name' => '',
    ])->assertSessionHasErrors(['type', 'name', 'category_id', 'location_id', 'latitude', 'longitude', 'description', 'event_date']);

    $this->actingAs($user)->post(route('user.reports.store'), [
        'type' => 'lost',
        'category_id' => $category->id,
        'location_id' => $location->id,
        'latitude' => -5.364500,
        'longitude' => 105.243400,
        'name' => 'Test File Buruk',
        'description' => 'Deskripsi barang minimal sepuluh karakter.',
        'event_date' => now()->toDateString(),
        'images' => [UploadedFile::fake()->create('exploit.php', 100, 'application/x-php')],
    ])->assertSessionHasErrors('images.0');
});

test('unverified and unreceived found items do not appear in public catalog until satpam verifies and receives them', function () {
    $finder = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $storage = StorageLocation::factory()->create();

    $foundItem = Item::factory()->found()->create([
        'user_id' => $finder->id,
        'name' => 'Powerbank Hitam Unila',
    ]);

    // Pending verification: hidden from catalog
    $this->get(route('items.index'))->assertDontSee('Powerbank Hitam Unila');

    // Satpam approves report -> still awaiting_deposit -> still hidden from catalog!
    $this->actingAs($satpam)
        ->post(route('satpam.verifications.verify', $foundItem), ['decision' => 'approve'])
        ->assertRedirect(route('satpam.verifications.index'));

    expect($foundItem->fresh()->verification_status)->toBe(VerificationStatus::Approved);
    $this->get(route('items.index'))->assertDontSee('Powerbank Hitam Unila');

    // Satpam records physical receipt -> stored -> now visible in public catalog!
    $this->actingAs($satpam)
        ->post(route('satpam.storage.receive', $foundItem), [
            'storage_location_id' => $storage->id,
            'inventory_code' => 'LF-TEST-001',
        ])
        ->assertRedirect(route('satpam.storage.index'));

    $fresh = $foundItem->fresh();
    expect($fresh->lifecycle_status)->toBe(ItemLifecycleStatus::Stored)
        ->and($fresh->storage_location_id)->toBe($storage->id)
        ->and($fresh->inventory_code)->toBe('LF-TEST-001');

    $this->get(route('items.index'))->assertSee('Powerbank Hitam Unila');
});

test('cancelled report is excluded from satpam pending queue and cannot be verified or edited', function () {
    $user = User::factory()->create();
    $satpam = User::factory()->satpam()->create();

    $item = Item::factory()->lost()->create([
        'user_id' => $user->id,
        'name' => 'Jaket Dibatalkan Pelapor',
    ]);

    $this->actingAs($user)
        ->post(route('user.reports.cancel', $item))
        ->assertRedirect(route('user.reports.index'));

    expect($item->fresh()->lifecycle_status)->toBe(ItemLifecycleStatus::Cancelled);

    // Excluded from Satpam pending queue web & API
    $this->actingAs($satpam)
        ->get(route('satpam.verifications.index'))
        ->assertOk()
        ->assertDontSee('Jaket Dibatalkan Pelapor');

    $satpamToken = $satpam->createToken('s')->plainTextToken;
    $this->withToken($satpamToken)
        ->getJson('/api/satpam/items/pending')
        ->assertOk()
        ->assertJsonMissing(['name' => 'Jaket Dibatalkan Pelapor']);

    // Satpam cannot verify cancelled item
    $this->actingAs($satpam)
        ->post(route('satpam.verifications.verify', $item), ['decision' => 'approve'])
        ->assertForbidden();

    // User cannot edit cancelled item
    $this->actingAs($user)
        ->get(route('user.reports.edit', $item))
        ->assertForbidden();
});

test('editing important fields on an approved report resets verification status and notifies satpam', function () {
    $user = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $item = Item::factory()->lost()->approved()->create([
        'user_id' => $user->id,
        'verified_by' => $satpam->id,
        'name' => 'Tas Ransel Lama',
    ]);

    $this->actingAs($user)
        ->put(route('user.reports.update', $item), [
            'category_id' => $item->category_id,
            'location_id' => $item->location_id,
            'name' => 'Tas Ransel Diubah',
            'description' => 'Deskripsi baru dengan detail tambahan warna abu-abu.',
            'secret_details' => 'Ada pin kampus di saku depan.',
            'event_date' => $item->event_date->toDateString(),
        ])
        ->assertRedirect(route('items.show', $item))
        ->assertSessionHas('success');

    $fresh = $item->fresh();
    expect($fresh->verification_status)->toBe(VerificationStatus::Pending)
        ->and($fresh->verified_by)->toBeNull()
        ->and($fresh->verified_at)->toBeNull()
        ->and($satpam->notifications()->count())->toBeGreaterThanOrEqual(1);

    // Temporarily removed from public catalog until Satpam re-verifies
    $this->get(route('items.index'))->assertDontSee('Tas Ransel Diubah');
});

test('invalid date query filters do not cause database errors on web or api', function () {
    $this->get(route('items.index', ['date_from' => 'not-a-date', 'date_to' => '9999-99-99']))
        ->assertOk();

    $this->getJson('/api/items?date_from=invalid-date')
        ->assertUnprocessable();
});
