<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator Sistem',
            'email' => 'admin@lostfound.test',
            'phone' => '081270000001',
            'password' => Hash::make('Admin12345!'),
            'role' => UserRole::Admin,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
        ]);

        User::create([
            'name' => 'Satpam Hendra Wijaya',
            'email' => 'satpam@lostfound.test',
            'phone' => '081270000002',
            'password' => Hash::make('Satpam12345!'),
            'role' => UserRole::Satpam,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        User::create([
            'name' => 'Satpam Rudi Hartono',
            'email' => 'satpam2@lostfound.test',
            'phone' => '081270000003',
            'password' => Hash::make('Satpam12345!'),
            'role' => UserRole::Satpam,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        User::create([
            'name' => 'Andi Pratama',
            'email' => 'user@lostfound.test',
            'phone' => '085269001122',
            'student_number' => '2217051001',
            'password' => Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@lostfound.test',
            'phone' => '085269002233',
            'student_number' => '2217051042',
            'password' => Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@lostfound.test',
            'phone' => '085269003344',
            'student_number' => '2317051018',
            'password' => Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'verified_by' => $admin->id,
        ]);

        User::create([
            'name' => 'Rina Kusuma',
            'email' => 'pending@lostfound.test',
            'phone' => '085269004455',
            'student_number' => '2417051099',
            'password' => Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Pending,
        ]);

        User::create([
            'name' => 'Akun Ditolak Demo',
            'email' => 'ditolak@lostfound.test',
            'phone' => '085269005566',
            'student_number' => '2417051000',
            'password' => Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Rejected,
            'verified_at' => now()->subDays(2),
            'verified_by' => $admin->id,
            'rejection_reason' => 'NPM tidak terdaftar sebagai mahasiswa aktif semester berjalan.',
        ]);
    }
}
