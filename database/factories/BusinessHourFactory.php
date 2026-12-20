<?php

namespace Database\Factories;

use App\Models\BusinessHour;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessHour>
 */
class BusinessHourFactory extends Factory
{
    public function definition(): array
    {
        return [
            'day_of_week' => fake()->numberBetween(0, 6),
            'is_open' => true,
            'opens_at' => '09:00:00',
            'closes_at' => '17:00:00',
            'break_starts_at' => null,
            'break_ends_at' => null,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => [
            'is_open' => false,
            'opens_at' => null,
            'closes_at' => null,
        ]);
    }
}
