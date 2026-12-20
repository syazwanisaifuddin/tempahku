<?php

namespace Database\Seeders;

use App\Models\BlockedDate;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class BlockedDateSeeder extends Seeder
{
    /**
     * Fixed-date Malaysian public holidays (month-day => name).
     */
    private const HOLIDAYS = [
        '01-01' => 'New Year\'s Day',
        '02-01' => 'Federal Territory Day',
        '05-01' => 'Labour Day',
        '08-31' => 'Hari Merdeka',
        '09-16' => 'Malaysia Day',
        '12-25' => 'Christmas Day',
    ];

    public function run(): void
    {
        $today = CarbonImmutable::today();

        // Block the fixed public holidays that fall within the next 90 days.
        foreach (range(0, 90) as $offset) {
            $date = $today->addDays($offset);

            if ($name = self::HOLIDAYS[$date->format('m-d')] ?? null) {
                BlockedDate::updateOrCreate(['date' => $date->toDateString()], ['reason' => $name]);
            }
        }

        // Plus one internal closure so the demo always shows a blocked day.
        $training = $today->addDays(9);
        BlockedDate::firstOrCreate(['date' => $training->toDateString()], ['reason' => 'Staff CPR training (clinic closed)']);
    }
}
