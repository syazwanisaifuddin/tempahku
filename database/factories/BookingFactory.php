<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    private const FIRST_NAMES = [
        'Nurul Aisyah', 'Muhammad Haziq', 'Siti Nur Amira', 'Ahmad Faris', 'Tan Wei Ling', 'Lim Jia Hui',
        'Rajesh Kumar', 'Priya Devi', 'Nur Iman', 'Wong Kar Mun', 'Mohd Firdaus', 'Kavitha Raman',
        'Aiman Hakimi', 'Chong Mei Yee', 'Farah Nadhirah', 'Arjun Nair', 'Lee Chee Keong', 'Hafizah',
    ];

    public function definition(): array
    {
        $start = CarbonImmutable::instance(fake()->dateTimeBetween('+1 day', '+14 days'))
            ->setTime(fake()->numberBetween(9, 15), fake()->randomElement([0, 30]));

        return [
            'reference' => Booking::generateReference(),
            'service_id' => Service::factory(),
            'customer_name' => fake()->randomElement(self::FIRST_NAMES),
            'customer_phone' => '601'.fake()->randomElement(['2', '3', '7', '9']).fake()->numerify('#######'),
            'customer_email' => fake()->boolean(70) ? fake()->safeEmail() : null,
            'notes' => null,
            'starts_at' => $start,
            'ends_at' => fn (array $attributes) => CarbonImmutable::parse($attributes['starts_at'])
                ->addMinutes(Service::find($attributes['service_id'])?->duration_minutes ?? 30),
            'price_cents' => fn (array $attributes) => Service::find($attributes['service_id'])?->price_cents ?? 5000,
            'status' => BookingStatus::Pending,
        ];
    }

    public function at(CarbonImmutable|string $start): static
    {
        return $this->state(fn () => ['starts_at' => CarbonImmutable::parse($start)]);
    }

    public function status(BookingStatus $status): static
    {
        return $this->state(fn () => [
            'status' => $status,
            'cancelled_at' => $status === BookingStatus::Cancelled ? now() : null,
        ]);
    }
}
