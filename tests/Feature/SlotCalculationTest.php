<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Service;
use App\Services\SlotService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotCalculationTest extends TestCase
{
    use RefreshDatabase;

    private SlotService $slots;

    private CarbonImmutable $monday;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStandardHours();
        // Sunday evening, the day before the date we query.
        $this->freezeAt('2027-01-03 20:00');
        $this->monday = CarbonImmutable::parse('2027-01-04', config('app.timezone'));
        $this->slots = app(SlotService::class);
    }

    private function times(Service $service, ?CarbonImmutable $date = null): array
    {
        return $this->slots->availableSlots($service, $date ?? $this->monday)
            ->map(fn (CarbonImmutable $s) => $s->format('H:i'))
            ->all();
    }

    public function test_slots_fill_opening_hours_and_skip_the_break(): void
    {
        $service = Service::factory()->duration(60)->create();

        $this->assertSame(
            ['09:00', '09:30', '10:00', '10:30', '11:00', '13:00', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00'],
            $this->times($service),
        );
    }

    public function test_service_duration_is_respected_at_closing_time(): void
    {
        $service = Service::factory()->duration(90)->create();
        $times = $this->times($service);

        $this->assertSame('15:30', end($times), 'A 90 minute service must finish by 17:00.');
        $this->assertNotContains('10:45', $times);
        $this->assertNotContains('11:00', $times, '11:00 + 90 min would run into the lunch break.');
    }

    public function test_existing_bookings_block_overlapping_slots(): void
    {
        $service = Service::factory()->duration(60)->create();
        Booking::factory()->for(Service::factory()->duration(30))->at('2027-01-04 10:00')->create();

        $times = $this->times($service);

        $this->assertContains('09:00', $times);   // 09:00–10:00 touches but does not overlap
        $this->assertNotContains('09:30', $times); // 09:30–10:30 overlaps
        $this->assertNotContains('10:00', $times);
        $this->assertContains('10:30', $times);   // starts right when the booking ends
    }

    public function test_cancelled_bookings_free_up_the_slot(): void
    {
        $service = Service::factory()->duration(30)->create();
        Booking::factory()->for($service)->at('2027-01-04 10:00')->status(BookingStatus::Cancelled)->create();

        $this->assertContains('10:00', $this->times($service));
    }

    public function test_no_slots_on_closed_days_blocked_dates_or_outside_the_window(): void
    {
        $service = Service::factory()->duration(30)->create();

        // Sunday is closed.
        $this->assertSame([], $this->times($service, CarbonImmutable::parse('2027-01-10')));

        // Blocked date (holiday).
        BlockedDate::factory()->create(['date' => '2027-01-05', 'reason' => 'Public holiday']);
        $this->assertSame([], $this->times($service, CarbonImmutable::parse('2027-01-05')));

        // In the past and beyond max_days_ahead.
        $this->assertSame([], $this->times($service, CarbonImmutable::parse('2027-01-02')));
        $this->assertSame([], $this->times($service, CarbonImmutable::parse('2027-03-01')));
    }

    public function test_minimum_notice_hides_slots_that_start_too_soon(): void
    {
        config(['tempahku.booking.min_notice_minutes' => 60]);
        $this->freezeAt('2027-01-04 10:10');
        $service = Service::factory()->duration(30)->create();

        $times = $this->times($service);

        $this->assertSame('11:30', $times[0]);
        $this->assertNotContains('11:00', $times);
    }
}
