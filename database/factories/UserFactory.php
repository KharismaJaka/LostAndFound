<?php

namespace Database\Factories;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'student_number' => fake()->unique()->numerify('221705####'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('User12345!'),
            'role' => UserRole::User,
            'status' => AccountStatus::Active,
            'verified_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AccountStatus::Pending,
            'verified_at' => null,
            'verified_by' => null,
        ]);
    }

    public function rejected(string $reason = 'Data identitas kampus tidak sesuai.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AccountStatus::Rejected,
            'verified_at' => null,
            'rejection_reason' => $reason,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AccountStatus::Inactive,
        ]);
    }

    public function satpam(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Satpam,
            'status' => AccountStatus::Active,
            'student_number' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
            'status' => AccountStatus::Active,
            'student_number' => null,
        ]);
    }
}
