<?php

use App\Enums\AccountStatus;
use App\Models\Category;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('api login succeeds for active user and blocks pending or inactive user', function () {
    $active = User::factory()->create(['password' => Hash::make('User12345!')]);
    $pending = User::factory()->pending()->create(['password' => Hash::make('User12345!')]);

    $this->postJson('/api/login', [
        'email' => $active->email,
        'password' => 'User12345!',
    ])->assertOk()
        ->assertJsonStructure(['message', 'token', 'token_type', 'user' => ['id', 'email', 'role', 'status']]);

    $this->postJson('/api/login', [
        'email' => $pending->email,
        'password' => 'User12345!',
    ])->assertForbidden();
});

test('protected api endpoints require token and enforce role restrictions', function () {
    $this->getJson('/api/me')->assertUnauthorized();

    $user = User::factory()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/me')
        ->assertOk()
        ->assertJsonPath('data.email', $user->email);

    $this->withToken($token)
        ->getJson('/api/admin/statistics')
        ->assertForbidden();

    $this->withToken($token)
        ->getJson('/api/satpam/items/pending')
        ->assertForbidden();
});

test('api end-to-end item report, satpam verification and storage, claim, handover, and logout revoke token', function () {
    $user = User::factory()->create();
    $claimant = User::factory()->create();
    $satpam = User::factory()->satpam()->create();
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $location = Location::factory()->create();
    $storage = StorageLocation::factory()->create();

    $userToken = $user->createToken('u')->plainTextToken;
    $claimantToken = $claimant->createToken('c')->plainTextToken;
    $satpamToken = $satpam->createToken('s')->plainTextToken;
    $adminToken = $admin->createToken('a')->plainTextToken;

    // Validation check
    $this->withToken($userToken)
        ->postJson('/api/items', [])
        ->assertUnprocessable();

    // User creates found report via API
    $createRes = $this->withToken($userToken)
        ->postJson('/api/items', [
            'type' => 'found',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'latitude' => -5.366120,
            'longitude' => 105.242950,
            'location_detail' => 'Koridor lab komputer lantai 2',
            'name' => 'Flashdisk Kingston 64GB',
            'description' => 'Ditemukan di laboratorium komputer lantai 2.',
            'event_date' => now()->toDateString(),
        ])
        ->assertCreated()
        ->assertJsonPath('data.latitude', -5.36612)
        ->assertJsonPath('data.longitude', 105.24295);

    $itemId = $createRes->json('data.id');

    // Satpam verifies and receives via API
    $this->app['auth']->forgetGuards();
    $this->withToken($satpamToken)
        ->patchJson("/api/satpam/items/{$itemId}/verify", ['decision' => 'approve'])
        ->assertOk();

    $this->withToken($satpamToken)
        ->postJson("/api/satpam/items/{$itemId}/receive", ['storage_location_id' => $storage->id])
        ->assertOk();

    // Claimant submits claim via API
    $this->app['auth']->forgetGuards();
    $claimRes = $this->withToken($claimantToken)
        ->postJson("/api/items/{$itemId}/claims", [
            'ownership_description' => 'Flashdisk berisi folder tugas Pemrograman Web Lanjut.',
        ])
        ->assertCreated();

    $claimId = $claimRes->json('data.id');

    // Satpam reviews and hands over via API
    $this->app['auth']->forgetGuards();
    $this->withToken($satpamToken)
        ->patchJson("/api/satpam/claims/{$claimId}/review", [
            'decision' => 'approve',
            'pickup_information' => 'Ambil di Pos Utama.',
        ])
        ->assertOk();

    $this->withToken($satpamToken)
        ->postJson("/api/satpam/claims/{$claimId}/handover", ['notes' => 'Diserahkan.'])
        ->assertCreated();

    // Claimant confirms receipt via API
    $this->app['auth']->forgetGuards();
    $this->withToken($claimantToken)
        ->postJson("/api/my-claims/{$claimId}/confirm-receipt")
        ->assertOk()
        ->assertJsonPath('data.status', 'completed');

    // Admin checks statistics
    $this->app['auth']->forgetGuards();
    $this->withToken($adminToken)
        ->getJson('/api/admin/statistics')
        ->assertOk()
        ->assertJsonPath('data.returned_found_items', 1)
        ->assertJsonPath('data.completed_claims', 1);

    // Logout revokes token
    $this->app['auth']->forgetGuards();
    $this->withToken($userToken)->postJson('/api/logout')->assertOk();
    $this->app['auth']->forgetGuards();
    $this->withToken($userToken)->getJson('/api/me')->assertUnauthorized();

    // Deactivated user's existing token is rejected & deleted
    $this->app['auth']->forgetGuards();
    $this->withToken($adminToken)
        ->patchJson("/api/admin/users/{$claimant->id}/status", ['status' => 'inactive'])
        ->assertOk();

    $this->app['auth']->forgetGuards();
    $this->withToken($claimantToken)->getJson('/api/me')->assertUnauthorized();

    // Even if a token still exists when status is non-active, active middleware blocks with 403
    $user->update(['status' => AccountStatus::Inactive]);
    $newToken = $user->createToken('stale')->plainTextToken;
    $this->app['auth']->forgetGuards();
    $this->withToken($newToken)->getJson('/api/me')->assertForbidden();
});
