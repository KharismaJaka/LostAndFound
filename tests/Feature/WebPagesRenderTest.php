<?php

use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

test('all public, user, satpam, and admin web pages render cleanly with seeded demo data', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@lostfound.test')->firstOrFail();
    $satpam = User::query()->where('email', 'satpam@lostfound.test')->firstOrFail();
    $user = User::query()->where('email', 'user@lostfound.test')->firstOrFail();
    $siti = User::query()->where('email', 'siti@lostfound.test')->firstOrFail();
    $pending = User::query()->where('email', 'pending@lostfound.test')->firstOrFail();

    // Public pages
    $this->get(route('home'))->assertOk()->assertSee('Lost & Found Kampus');
    $this->get(route('items.index'))->assertOk();
    $this->get(route('items.index', ['q' => 'Dompet', 'type' => 'found']))->assertOk();
    $this->get(route('login'))->assertOk();
    $this->get(route('register'))->assertOk();

    // Pending user status page
    $this->actingAs($pending)->get(route('account.status'))->assertOk()->assertSee('Menunggu Verifikasi');

    // User pages
    $storedItem = Item::query()->availableForClaim()->where('user_id', '!=', $user->id)->firstOrFail();
    $userClaim = Claim::query()->where('user_id', $user->id)->firstOrFail();

    $this->actingAs($user)->get(route('user.dashboard'))->assertOk();
    $this->actingAs($user)->get(route('user.reports.index'))->assertOk();
    $this->actingAs($user)->get(route('user.reports.create', ['type' => 'lost']))->assertOk();
    $this->actingAs($user)->get(route('user.reports.create', ['type' => 'found']))->assertOk();
    $this->actingAs($user)->get(route('user.claims.index'))->assertOk();
    $this->actingAs($user)->get(route('user.claims.show', $userClaim))->assertOk();
    $this->actingAs($user)->get(route('items.show', $storedItem))->assertOk();
    $this->actingAs($user)->get(route('notifications.index'))->assertOk();
    $this->actingAs($user)->get(route('profile.edit'))->assertOk();

    // Claim create page for Siti on an unclaimed stored item
    $unclaimedStored = Item::query()->availableForClaim()->where('user_id', '!=', $siti->id)
        ->whereDoesntHave('claims', fn ($q) => $q->where('user_id', $siti->id))
        ->firstOrFail();
    $this->actingAs($siti)->get(route('user.claims.create', $unclaimedStored))->assertOk();

    // Satpam pages
    $pendingItem = Item::query()->where('verification_status', 'pending')->firstOrFail();
    $pendingClaim = Claim::query()->where('status', 'pending')->firstOrFail();

    $this->actingAs($satpam)->get(route('satpam.dashboard'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.verifications.index'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.verifications.show', $pendingItem))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.storage.awaiting'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.storage.index'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.storage.create-found'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.claims.index'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.claims.show', $pendingClaim))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.handovers.index'))->assertOk();
    $this->actingAs($satpam)->get(route('satpam.activities.index'))->assertOk();

    // Admin pages + CSV export
    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users.verifications'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.satpam.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.locations.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.storage-locations.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.items'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.claims'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.handovers'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.logs'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.reports'))->assertOk();
    $this->actingAs($admin)->get(route('admin.monitoring.export'))->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');
});
