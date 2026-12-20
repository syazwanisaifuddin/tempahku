<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'General Consultation', 'Health Screening', 'Vaccination', 'Dressing & Wound Care',
            'Blood Test', 'Medical Check-up', 'Physiotherapy Session', 'Ear Cleaning',
        ]);

        return [
            'name' => $name,
            'description' => fake()->sentence(12),
            'duration_minutes' => fake()->randomElement([15, 30, 45, 60]),
            'price_cents' => fake()->randomElement([3000, 4500, 6000, 8000, 12000]),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function duration(int $minutes): static
    {
        return $this->state(fn () => ['duration_minutes' => $minutes]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
