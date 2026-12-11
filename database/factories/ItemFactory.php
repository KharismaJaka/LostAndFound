<?php

namespace Database\Factories;

use App\Enums\ItemLifecycleStatus;
use App\Enums\ItemType;
use App\Enums\VerificationStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StorageLocation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'latitude' => round(-5.3645 + (fake()->numberBetween(-220, 220) / 100000), 6),
            'longitude' => round(105.2434 + (fake()->numberBetween(-220, 220) / 100000), 6),
            'location_detail' => fake()->optional(0.7)->sentence(5),
            'type' => ItemType::Lost,
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'event_date' => now()->subDays(fake()->numberBetween(0, 7))->toDateString(),
            'verification_status' => VerificationStatus::Pending,
            'lifecycle_status' => ItemLifecycleStatus::Searching,
        ];
    }

    public function withoutCoordinates(): static
    {
        return $this->state(fn (array $attributes) => [
            'latitude' => null,
            'longitude' => null,
            'location_detail' => null,
        ]);
    }

    public function lost(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ItemType::Lost,
            'lifecycle_status' => ItemLifecycleStatus::Searching,
        ]);
    }

    public function found(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ItemType::Found,
            'lifecycle_status' => ItemLifecycleStatus::AwaitingDeposit,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => VerificationStatus::Approved,
            'verified_at' => now(),
        ]);
    }

    public function stored(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ItemType::Found,
            'verification_status' => VerificationStatus::Approved,
            'verified_at' => now(),
            'lifecycle_status' => ItemLifecycleStatus::Stored,
            'storage_location_id' => StorageLocation::factory(),
            'inventory_code' => 'LF-'.now()->format('Ym').'-'.Str::upper(Str::random(5)),
            'received_at' => now(),
        ]);
    }
}
