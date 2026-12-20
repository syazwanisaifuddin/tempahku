<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Service;
use App\Services\SlotService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CancellationTest extends TestCase
{
    use RefreshDatabase;

    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStandardHours();
        $this->freezeAt('2027-01-03 20:00');

        $this->booking = Booking::factory()
            ->for(Service::factory()->duration(30))
            ->at('2027-01-04 10:00')
            ->create(['customer_phone' => '60123456789', 'reference' => 'TK-ABC234']);
    }

    public function test_customer_can_find_booking_by_reference_and_phone(): void
    {
        $response = $this->post(route('lookup.store'), ['reference' => 'tk-abc234', 'phone' => '+60 12-345 6789']);

        $response->assertRedirect();
        $this->assertStringContainsString('/my-booking/TK-ABC234', $response->headers->get('Location'));
        $this->assertStringContainsString('signature=', $response->headers->get('Location'));
    }

    public function test_lookup_fails_with_the_wrong_phone_number(): void
    {
        $this->from(route('lookup.create'))
            ->post(route('lookup.store'), ['reference' => 'TK-ABC234', 'phone' => '0199999999'])
            ->assertRedirect(route('lookup.create'))
            ->assertSessionHasErrors('reference');
    }

    public function test_customer_can_cancel_and_the_slot_becomes_available_again(): void
    {
        $slots = app(SlotService::class);
        $start = CarbonImmutable::parse('2027-01-04 10:00');
        $this->assertFalse($slots->isAvailable($this->booking->service, $start));

        $cancelUrl = URL::temporarySignedRoute('bookings.cancel', now()->addHour(), ['booking' => $this->booking->reference]);
        $this->post($cancelUrl)->assertRedirect()->assertSessionHas('status');

        $this->booking->refresh();
        $this->assertSame(BookingStatus::Cancelled, $this->booking->status);
        $this->assertNotNull($this->booking->cancelled_at);
        $this->assertTrue($slots->isAvailable($this->booking->service, $start));
    }

    public function test_customer_cannot_cancel_inside_the_cutoff_window(): void
    {
        config(['tempahku.booking.cancel_cutoff_hours' => 2]);
        $this->freezeAt('2027-01-04 08:30'); // 1.5 hours before

        $cancelUrl = URL::temporarySignedRoute('bookings.cancel', now()->addHour(), ['booking' => $this->booking->reference]);
        $this->post($cancelUrl)->assertSessionHas('error');

        $this->assertSame(BookingStatus::Pending, $this->booking->fresh()->status);
    }

    public function test_completed_bookings_cannot_be_cancelled_by_the_customer(): void
    {
        $this->booking->update(['status' => BookingStatus::Completed]);

        $cancelUrl = URL::temporarySignedRoute('bookings.cancel', now()->addHour(), ['booking' => $this->booking->reference]);
        $this->post($cancelUrl)->assertSessionHas('error');

        $this->assertSame(BookingStatus::Completed, $this->booking->fresh()->status);
    }
}
