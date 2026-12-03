<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Exceptions\DomainException;
use App\Models\User;
use App\Notifications\AccountStatusNotification;
use App\Notifications\NewRegistrationNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

class AccountService
{
    public function __construct(private ActivityLogService $activityLog) {}

    /**
     * @param  array{name: string, email: string, phone?: ?string, student_number?: ?string, password: string}  $data
     */
    public function registerUser(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'student_number' => $data['student_number'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => UserRole::User,
                'status' => AccountStatus::Pending,
            ]);

            $this->activityLog->log(
                $user,
                'user.registered',
                $user,
                "Pengguna baru {$user->name} ({$user->email}) mendaftar dan menunggu verifikasi Admin.",
            );

            $admins = User::query()
                ->role(UserRole::Admin)
                ->active()
                ->get();

            if ($admins->isNotEmpty()) {
                Notification::send($admins, new NewRegistrationNotification($user));
            }

            return $user;
        });
    }

    public function verifyUser(User $targetUser, User $admin, bool $approve, ?string $rejectionReason = null): User
    {
        if ($targetUser->role !== UserRole::User) {
            throw new DomainException('Verifikasi pendaftaran hanya berlaku untuk akun User.');
        }

        if ($targetUser->status !== AccountStatus::Pending) {
            throw new DomainException('Akun ini tidak berada dalam status menunggu verifikasi.');
        }

        if (! $approve && blank($rejectionReason)) {
            throw new DomainException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($targetUser, $admin, $approve, $rejectionReason): User {
            $newStatus = $approve ? AccountStatus::Active : AccountStatus::Rejected;

            $targetUser->update([
                'status' => $newStatus,
                'verified_at' => now(),
                'verified_by' => $admin->id,
                'rejection_reason' => $approve ? null : $rejectionReason,
            ]);

            if (! $approve) {
                $this->revokeUserAccess($targetUser);
            }

            $action = $approve ? 'user.approved' : 'user.rejected';
            $desc = $approve
                ? "Admin {$admin->name} menyetujui pendaftaran akun {$targetUser->name}."
                : "Admin {$admin->name} menolak pendaftaran akun {$targetUser->name}. Alasan: {$rejectionReason}";

            $this->activityLog->log($admin, $action, $targetUser, $desc);

            $targetUser->notify(new AccountStatusNotification($newStatus, $rejectionReason));

            return $targetUser->fresh();
        });
    }

    /**
     * @param  array{name: string, email: string, phone?: ?string, password: string}  $data
     */
    public function createSatpam(array $data, User $admin): User
    {
        return DB::transaction(function () use ($data, $admin): User {
            $satpam = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => UserRole::Satpam,
                'status' => AccountStatus::Active,
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ]);

            $this->activityLog->log(
                $admin,
                'satpam.created',
                $satpam,
                "Admin {$admin->name} menambahkan akun Satpam {$satpam->name} ({$satpam->email}).",
            );

            return $satpam;
        });
    }

    public function updateAccountStatus(User $targetUser, AccountStatus $newStatus, User $admin, ?string $reason = null): User
    {
        if ($targetUser->isAdmin() && $newStatus !== AccountStatus::Active) {
            $otherActiveAdmins = User::query()
                ->role(UserRole::Admin)
                ->active()
                ->whereKeyNot($targetUser->id)
                ->count();

            if ($otherActiveAdmins === 0) {
                throw new DomainException('Admin aktif terakhir tidak dapat dinonaktifkan.', 422);
            }
        }

        if ($newStatus === AccountStatus::Rejected && blank($reason)) {
            throw new DomainException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($targetUser, $newStatus, $admin, $reason): User {
            $targetUser->update([
                'status' => $newStatus,
                'verified_at' => $newStatus === AccountStatus::Active ? ($targetUser->verified_at ?? now()) : $targetUser->verified_at,
                'verified_by' => $newStatus === AccountStatus::Active ? ($targetUser->verified_by ?? $admin->id) : $targetUser->verified_by,
                'rejection_reason' => $newStatus === AccountStatus::Rejected ? $reason : null,
            ]);

            if ($newStatus !== AccountStatus::Active) {
                $this->revokeUserAccess($targetUser);
            }

            $this->activityLog->log(
                $admin,
                'user.status_updated',
                $targetUser,
                "Admin {$admin->name} mengubah status akun {$targetUser->name} menjadi {$newStatus->label()}.",
                ['status' => $newStatus->value, 'reason' => $reason],
            );

            $targetUser->notify(new AccountStatusNotification($newStatus, $reason));

            return $targetUser->fresh();
        });
    }

    public function revokeUserAccess(User $user): void
    {
        $user->tokens()->delete();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }
    }
}
