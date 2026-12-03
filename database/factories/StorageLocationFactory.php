<?php

namespace Database\Factories;

use App\Models\Location;
use App\Models\StorageLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorageLocation>
 */
class StorageLocationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Pos Satpam '.fake()->unique()->word(),
            'location_id' => Location::factory(),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
