<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Fills the calendar with realistic, non-overlapping bookings from two weeks
 * ago to ten days ahead, so the dashboard and booking list look lived-in.
 */
class BookingSeeder extends Seeder
{
    private const CUSTOMERS = [
        ['Nurul Aisyah binti Rahman', '0123456781'], ['Muhammad Haziq bin Azman', '0198765432'],
        ['Tan Wei Ling', '0167788990'], ['Rajesh Kumar a/l Subramaniam', '0172233445'],
        ['Siti Nur Amira', '0134455667'], ['Lim Jia Hui', '0126677889'],
        ['Ahmad Faris bin Kamal', '0189988776'], ['Priya Devi a/p Murugan', '0145566778'],
        ['Wong Kar Mun', '0163344556'], ['Mohd Firdaus bin Ismail', '0112345678'],
        ['Farah Nadhirah', '0197766554'], ['Chong Mei Yee', '0128899001'],
        ['Arjun Nair', '0174455331'], ['Nur Iman Sofea', '0139900112'],
        ['Lee Chee Keong', '0166543210'], ['Kavitha a/p Raman', '0187654321'],
    ];

    private const NOTES = [
        null, null, null, null,
        'Allergic to penicillin.',
        'First visit, please prepare registration form.',
        'Need medical certificate (MC) for work.',
        'Prefer female doctor if possible.',
        'Coming with my 2 children.',
    ];

    public function run(): void
    {
        mt_srand(2026);

        $services = Service::all();
        $hours = BusinessHour::all()->keyBy('day_of_week');
        $blocked = BlockedDate::pluck('date')->map->toDateString()->all();
        $now = CarbonImmutable::now();

        foreach (range(-14, 10) as $offset) {
            $date = CarbonImmutable::today()->addDays($offset);
            $day = $hours->get($date->dayOfWeek);

            if (! $day?->is_open || in_array($date->toDateString(), $blocked, true)) {
                continue;
            }

            $cursor = $date->setTimeFromTimeString($day->opens_at);
            $close = $date->setTimeFromTimeString($day->closes_at);
            $breakStart = $day->hasBreak() ? $date->setTimeFromTimeString($day->break_starts_at) : null;
            $breakEnd = $day->hasBreak() ? $date->setTimeFromTimeString($day->break_ends_at) : null;

            // Busier soon, quieter further out.
            $fillRate = $offset > 5 ? 25 : 55;

            while ($cursor->lt($close)) {
                $service = $services->random();
                $end = $cursor->addMinutes($service->duration_minutes);

                $hitsBreak = $breakStart && $cursor->lt($breakEnd) && $end->gt($breakStart);

                if ($end->gt($close) || $hitsBreak || mt_rand(1, 100) > $fillRate) {
                    $cursor = $hitsBreak ? $breakEnd : $cursor->addMinutes(30);

                    continue;
                }

                [$name, $phone] = self::CUSTOMERS[array_rand(self::CUSTOMERS)];

                Booking::create([
                    'reference' => Booking::generateReference(),
                    'service_id' => $service->id,
                    'customer_name' => $name,
                    'customer_phone' => '6'.$phone,
                    'customer_email' => mt_rand(0, 1) ? strtolower(strtok($name, ' ')).mt_rand(10, 99).'@example.com' : null,
                    'notes' => self::NOTES[array_rand(self::NOTES)],
                    'starts_at' => $cursor,
                    'ends_at' => $end,
                    'price_cents' => $service->price_cents,
                    'status' => $status = $this->statusFor($end, $now),
                    'cancelled_at' => $status === BookingStatus::Cancelled ? $cursor->subDay() : null,
                    'created_at' => $cursor->subDays(mt_rand(1, 6)),
                ]);

                // Leave a small random gap after each appointment.
                $cursor = $end->addMinutes(mt_rand(0, 2) * 15);
            }
        }
    }

    private function statusFor(CarbonImmutable $end, CarbonImmutable $now): BookingStatus
    {
        $roll = mt_rand(1, 100);

        if ($end->lt($now)) {
            return match (true) {
                $roll <= 82 => BookingStatus::Completed,
                $roll <= 92 => BookingStatus::NoShow,
                default => BookingStatus::Cancelled,
            };
        }

        return match (true) {
            $roll <= 55 => BookingStatus::Confirmed,
            $roll <= 92 => BookingStatus::Pending,
            default => BookingStatus::Cancelled,
        };
    }
}
