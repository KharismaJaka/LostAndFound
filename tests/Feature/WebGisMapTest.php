<?php

use App\Enums\ItemLifecycleStatus;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('new reports require explicit valid coordinates and store location detail', function () {
    $user = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $category = Category::factory()->create();
    $location = Location::factory()->create();
    $storage = StorageLocation::factory()->create();

    // Missing coordinates rejected (no silent default coordinate saved)
    $this->actingAs($user)
        ->post(route('user.reports.store'), [
            'type' => 'lost',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'name' => 'Kunci Tanpa Titik',
            'description' => 'Kunci hilang tanpa memilih titik peta.',
            'event_date' => now()->toDateString(),
        ])
        ->assertSessionHasErrors(['latitude', 'longitude']);

    expect(Item::query()->where('name', 'Kunci Tanpa Titik')->exists())->toBeFalse();

    // Out-of-range coordinates rejected
    $this->actingAs($user)
        ->post(route('user.reports.store'), [
            'type' => 'lost',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'latitude' => -95.123456,
            'longitude' => 185.654321,
            'name' => 'Koordinat Tidak Valid',
            'description' => 'Menguji validasi batas koordinat global.',
            'event_date' => now()->toDateString(),
        ])
        ->assertSessionHasErrors(['latitude', 'longitude']);

    // Satpam walk-in found report stores DECIMAL(9,6) coordinates + location_detail
    $this->actingAs($satpam)
        ->post(route('satpam.storage.store-found'), [
            'type' => 'found',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'storage_location_id' => $storage->id,
            'latitude' => -5.365123,
            'longitude' => 105.243987,
            'location_detail' => 'Sebelah utara gedung perpustakaan',
            'name' => 'Kalkulator Ilmiah Casio',
            'description' => 'Kalkulator ditemukan di bangku taman utara perpustakaan.',
            'event_date' => now()->toDateString(),
        ])
        ->assertRedirect(route('satpam.storage.index'));

    $created = Item::query()->where('name', 'Kalkulator Ilmiah Casio')->firstOrFail();
    expect((float) $created->latitude)->toBe(-5.365123)
        ->and((float) $created->longitude)->toBe(105.243987)
        ->and($created->location_detail)->toBe('Sebelah utara gedung perpustakaan');
});

test('updating report coordinates enforces paired validation and triggers satpam re-verification', function () {
    $user = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $item = Item::factory()->lost()->approved()->create([
        'user_id' => $user->id,
        'verified_by' => $satpam->id,
        'latitude' => -5.364500,
        'longitude' => 105.243400,
    ]);

    // Half-pair on legacy item rejected
    $legacyItem = Item::factory()->lost()->withoutCoordinates()->create([
        'user_id' => $user->id,
    ]);

    $this->actingAs($user)
        ->put(route('user.reports.update', $legacyItem), [
            'category_id' => $legacyItem->category_id,
            'location_id' => $legacyItem->location_id,
            'latitude' => -5.365000,
            'longitude' => null,
            'name' => $legacyItem->name,
            'description' => $legacyItem->description,
            'event_date' => $legacyItem->event_date->toDateString(),
        ])
        ->assertSessionHasErrors('longitude');

    // Legacy item without coordinates can still update metadata cleanly
    $this->actingAs($user)
        ->put(route('user.reports.update', $legacyItem), [
            'category_id' => $legacyItem->category_id,
            'location_id' => $legacyItem->location_id,
            'latitude' => '',
            'longitude' => '',
            'name' => 'Laporan Lama Diperbarui',
            'description' => 'Deskripsi diperbarui tanpa wajib koordinat lama.',
            'event_date' => $legacyItem->event_date->toDateString(),
        ])
        ->assertRedirect(route('items.show', $legacyItem));

    expect($legacyItem->fresh()->name)->toBe('Laporan Lama Diperbarui')
        ->and($legacyItem->fresh()->hasCoordinates())->toBeFalse();

    // Changing coordinates on an approved report resets verification status and notifies Satpam
    $this->actingAs($user)
        ->put(route('user.reports.update', $item), [
            'category_id' => $item->category_id,
            'location_id' => $item->location_id,
            'latitude' => -5.366200,
            'longitude' => 105.244100,
            'location_detail' => 'Dipindahkan ke dekat gedung MIPA',
            'name' => $item->name,
            'description' => $item->description,
            'event_date' => $item->event_date->toDateString(),
        ])
        ->assertRedirect(route('items.show', $item));

    $fresh = $item->fresh();
    expect($fresh->verification_status)->toBe(VerificationStatus::Pending)
        ->and($fresh->verified_by)->toBeNull()
        ->and((float) $fresh->latitude)->toBe(-5.3662)
        ->and((float) $fresh->longitude)->toBe(105.2441)
        ->and($satpam->notifications()->count())->toBeGreaterThanOrEqual(1);
});

test('geojson map api returns RFC 7946 longitude-latitude order, applies haversine radius filter, and protects non-public data', function () {
    $category = Category::factory()->create();
    $location = Location::factory()->create();
    $user = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $admin = User::factory()->admin()->create();

    // Public item ~35m from center (-5.364500, 105.243400)
    $nearFound = Item::factory()->stored()->create([
        'category_id' => $category->id,
        'location_id' => $location->id,
        'latitude' => -5.364750,
        'longitude' => 105.243450,
        'name' => 'Dompet Dekat Pusat',
        'secret_details' => 'RAHASIA-TIDAK-BOLEH-TAMPIL',
    ]);

    // Public item ~420m away from center
    $farLost = Item::factory()->lost()->approved()->create([
        'category_id' => $category->id,
        'location_id' => $location->id,
        'latitude' => -5.368200,
        'longitude' => 105.244200,
        'name' => 'Tas Jauh Dari Pusat',
    ]);

    // Non-public items (pending, awaiting_deposit, cancelled) + legacy without coordinates
    Item::factory()->lost()->create([
        'verification_status' => VerificationStatus::Pending,
        'latitude' => -5.364600,
        'longitude' => 105.243410,
        'name' => 'Pending Rahasia',
    ]);
    Item::factory()->found()->approved()->create([
        'lifecycle_status' => ItemLifecycleStatus::AwaitingDeposit,
        'latitude' => -5.364620,
        'longitude' => 105.243420,
        'name' => 'Belum Diserahkan Satpam',
    ]);
    Item::factory()->lost()->approved()->withoutCoordinates()->create([
        'name' => 'Laporan Lama Tanpa Koordinat',
    ]);

    // GeoJSON order check ([longitude, latitude]) and non-public exclusion
    $res = $this->getJson('/api/map/items')
        ->assertOk()
        ->assertJsonPath('type', 'FeatureCollection');

    $names = collect($res->json('features'))->pluck('properties.name')->all();
    expect($names)->toContain('Dompet Dekat Pusat', 'Tas Jauh Dari Pusat')
        ->not->toContain('Pending Rahasia', 'Belum Diserahkan Satpam', 'Laporan Lama Tanpa Koordinat');

    $nearFeature = collect($res->json('features'))->firstWhere('properties.id', $nearFound->id);
    expect($nearFeature['geometry']['type'])->toBe('Point')
        ->and($nearFeature['geometry']['coordinates'][0])->toEqual(105.24345)
        ->and($nearFeature['geometry']['coordinates'][1])->toEqual(-5.36475)
        ->and($nearFeature['properties'])->not->toHaveKey('secret_details');

    // Haversine 50m radius filter includes ~28m item, excludes ~420m item
    $radius50 = $this->getJson('/api/map/items?lat=-5.364500&lng=105.243400&radius=50')
        ->assertOk();
    $names50 = collect($radius50->json('features'))->pluck('properties.name')->all();
    expect($names50)->toContain('Dompet Dekat Pusat')
        ->not->toContain('Tas Jauh Dari Pusat');

    // Haversine 500m radius filter includes both
    $radius500 = $this->getJson('/api/map/items?lat=-5.364500&lng=105.243400&radius=500')
        ->assertOk();
    $names500 = collect($radius500->json('features'))->pluck('properties.name')->all();
    expect($names500)->toContain('Dompet Dekat Pusat', 'Tas Jauh Dari Pusat');

    // Invalid radius (e.g. 999m) fails validation
    $this->getJson('/api/map/items?lat=-5.364500&lng=105.243400&radius=999')
        ->assertUnprocessable();

    // Monitoring scope forbidden for guests and regular users
    $this->getJson('/api/map/items?scope=monitoring')->assertForbidden();
    $userToken = $user->createToken('u')->plainTextToken;
    $this->withToken($userToken)->getJson('/api/map/items?scope=monitoring')->assertForbidden();

    // Allowed for Satpam / Admin Sanctum tokens
    $this->app['auth']->forgetGuards();
    $adminToken = $admin->createToken('a')->plainTextToken;
    $monRes = $this->withToken($adminToken)->getJson('/api/map/items?scope=monitoring')->assertOk();
    $monNames = collect($monRes->json('features'))->pluck('properties.name')->all();
    expect($monNames)->toContain('Pending Rahasia', 'Belum Diserahkan Satpam');
});

test('webgis pages, detail map, satpam map views, and admin heatmap render with proper authorization', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::query()->where('email', 'user@lostfound.test')->firstOrFail();
    $satpam = User::query()->where('email', 'satpam@lostfound.test')->firstOrFail();
    $admin = User::query()->where('email', 'admin@lostfound.test')->firstOrFail();

    $mappedItem = Item::query()->publicCatalog()->withCoordinates()->firstOrFail();
    $legacyItem = Item::query()->without('images')->whereNull('latitude')->firstOrFail();
    $pendingItem = Item::query()->pendingVerification()->firstOrFail();
    $claim = Claim::query()->firstOrFail();

    // Public & User WebGIS map
    $this->get(route('map.index'))->assertOk()->assertSee('Peta Persebaran WebGIS');
    $this->actingAs($user)->get(route('map.index'))->assertOk();

    // Detail page with coordinates & legacy item without coordinates
    $this->get(route('items.show', $mappedItem))->assertOk()->assertSee($mappedItem->formattedCoordinates());
    $this->get(route('items.show', $legacyItem))->assertOk()->assertSee('belum memiliki titik koordinat peta');

    // Satpam verification & claim comparison maps
    $this->actingAs($satpam)->get(route('satpam.verifications.show', $pendingItem))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.claims.show', $claim))->assertOk();

    // Admin map & GeoJSON restricted from User/Satpam
    $this->actingAs($user)->get(route('admin.map.index'))->assertForbidden();
    $this->actingAs($satpam)->get(route('admin.map.geojson'))->assertForbidden();

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Statistik Lokasi Paling Sering Mengalami Kehilangan');
    $this->actingAs($admin)->get(route('admin.map.index'))
        ->assertOk()
        ->assertSee('Aktifkan Heatmap Hotspot');
    $this->actingAs($admin)->getJson(route('admin.map.geojson'))
        ->assertOk()
        ->assertJsonPath('type', 'FeatureCollection');
});
