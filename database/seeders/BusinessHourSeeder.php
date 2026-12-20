<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use Illuminate\Database\Seeder;

class BusinessHourSeeder extends Seeder
{
    public function run(): void
    {
        $weekday = ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '13:00', 'break_ends_at' => '14:00'];

        $week = [
            1 => $weekday,
            2 => $weekday,
            3 => $weekday,
            4 => $weekday,
            // Longer Friday break for Friday prayers.
            5 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '18:00', 'break_starts_at' => '12:30', 'break_ends_at' => '14:30'],
            6 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '17:00', 'break_starts_at' => null, 'break_ends_at' => null],
            0 => ['is_open' => true, 'opens_at' => '09:00', 'closes_at' => '13:00', 'break_starts_at' => null, 'break_ends_at' => null],
        ];

        foreach ($week as $day => $hours) {
            BusinessHour::updateOrCreate(['day_of_week' => $day], $hours);
        }
    }
}
