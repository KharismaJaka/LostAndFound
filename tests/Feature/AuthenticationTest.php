<?php

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('user can register and is assigned user role with pending status regardless of input', function () {
    $response = $this->post(route('register'), [
        'name' => 'Mahasiswa Baru',
        'email' => 'maba@lostfound.test',
        'phone' => '081234567890',
        'student_number' => '2517051001',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'role' => 'admin',
        'status' => 'active',
    ]);

    $response->assertRedirect(route('account.status'));

    $user = User::query()->where('email', 'maba@lostfound.test')->firstOrFail();
    expect($user->role)->toBe(UserRole::User)
        ->and($user->status)->toBe(AccountStatus::Pending);
});

test('pending user cannot access main features', function () {
    $pending = User::factory()->pending()->create();

    $this->actingAs($pending)
        ->get(route('user.dashboard'))
        ->assertRedirect(route('account.status'));

    $this->actingAs($pending)
        ->get(route('user.reports.create'))
        ->assertRedirect(route('account.status'));
});

test('admin can approve pending user and active user can login', function () {
    $admin = User::factory()->admin()->create();
    $pending = User::factory()->pending()->create([
        'password' => Hash::make('User12345!'),
    ]);

    $this->actingAs($admin)
        ->post(route('admin.users.verify', $pending), [
            'decision' => 'approve',
        ])
        ->assertSessionHas('success');

    expect($pending->fresh()->status)->toBe(AccountStatus::Active);

    auth()->logout();

    $this->post(route('login'), [
        'email' => $pending->email,
        'password' => 'User12345!',
    ])->assertRedirect(route('user.dashboard'));

    $this->assertAuthenticatedAs($pending);
});

test('admin can reject pending user with mandatory reason', function () {
    $admin = User::factory()->admin()->create();
    $pending = User::factory()->pending()->create();

    $this->actingAs($admin)
        ->post(route('admin.users.verify', $pending), [
            'decision' => 'reject',
            'rejection_reason' => 'NPM tidak valid.',
        ])
        ->assertSessionHas('success');

    $fresh = $pending->fresh();
    expect($fresh->status)->toBe(AccountStatus::Rejected)
        ->and($fresh->rejection_reason)->toBe('NPM tidak valid.');
});

test('inactive user cannot access system or login', function () {
    $inactive = User::factory()->inactive()->create([
        'password' => Hash::make('User12345!'),
    ]);

    $this->post(route('login'), [
        'email' => $inactive->email,
        'password' => 'User12345!',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($inactive)
        ->get(route('user.dashboard'))
        ->assertRedirect(route('login'));
});

test('logout terminates authenticated session', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('last active admin cannot be deactivated', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->patch(route('admin.users.status', $admin), [
            'status' => 'inactive',
        ])
        ->assertSessionHas('error');

    expect($admin->fresh()->status)->toBe(AccountStatus::Active);
});
