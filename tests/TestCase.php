<?php

namespace Tests;

use App\Models\BusinessHour;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Monday to Saturday 09:00–17:00 with a 12:00–13:00 lunch break, closed on Sunday.
     */
    protected function seedStandardHours(): void
    {
        foreach (range(1, 6) as $day) {
            BusinessHour::factory()->create([
                'day_of_week' => $day,
                'opens_at' => '09:00:00',
                'closes_at' => '17:00:00',
                'break_starts_at' => '12:00:00',
                'break_ends_at' => '13:00:00',
            ]);
        }

        BusinessHour::factory()->closed()->create(['day_of_week' => 0]);
    }

    /**
     * Freeze time in the app timezone (Asia/Kuala_Lumpur).
     */
    protected function freezeAt(string $datetime): CarbonImmutable
    {
        $now = CarbonImmutable::parse($datetime, config('app.timezone'));
        $this->travelTo($now);

        return $now;
    }
}
