<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingReceived;
use App\Notifications\NewBookingAlert;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedStandardHours();
        $this->freezeAt('2027-01-03 20:00'); // Sunday evening
        $this->service = Service::factory()->duration(30)->create(['name' => 'General Consultation', 'price_cents' => 3500]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'service_id' => $this->service->id,
            'starts_at' => '2027-01-04 10:00',
            'customer_name' => 'Nurul Aisyah',
            'customer_phone' => '012-345 6789',
            'customer_email' => 'aisyah@example.com',
            'notes' => 'First visit',
        ], $overrides);
    }

    public function test_landing_and_slot_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('General Consultation')->assertSee('RM 35.00');

        $this->get(route('bookings.create', ['service' => $this->service, 'date' => '2027-01-04']))
            ->assertOk()
            ->assertSee('9:00 AM')
            ->assertDontSee('12:00 PM'); // lunch break
    }

    public function test_customer_can_book_an_available_slot(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();

        $response = $this->post(route('bookings.store'), $this->payload());

        $booking = Booking::sole();
        $response->assertRedirect();
        $this->assertStringContainsString("/my-booking/{$booking->reference}", $response->headers->get('Location'));

        $this->assertSame(BookingStatus::Pending, $booking->status);
        $this->assertSame('60123456789', $booking->customer_phone);
        $this->assertSame('2027-01-04 10:00:00', $booking->starts_at->toDateTimeString());
        $this->assertSame('2027-01-04 10:30:00', $booking->ends_at->toDateTimeString());
        $this->assertSame(3500, $booking->price_cents);
        $this->assertMatchesRegularExpression('/^TK-[A-Z2-9]{6}$/', $booking->reference);

        Notification::assertSentOnDemand(BookingReceived::class);
        Notification::assertSentTo($admin, NewBookingAlert::class);
    }

    public function test_confirmation_page_shows_reference_and_whatsapp_link(): void
    {
        $this->post(route('bookings.store'), $this->payload());
        $booking = Booking::sole();

        $this->get($booking->manageUrl())
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee('https://wa.me/'.config('tempahku.business.whatsapp'), false)
            ->assertSee(rawurlencode("Ref: {$booking->reference}"), false);
    }

    public function test_booking_pages_require_a_valid_signature(): void
    {
        $booking = Booking::factory()->for($this->service)->at('2027-01-04 10:00')->create();

        $this->get(route('bookings.show', $booking))->assertForbidden();
        $this->post(route('bookings.cancel', $booking))->assertForbidden();
    }

    public function test_the_same_slot_cannot_be_booked_twice(): void
    {
        $this->post(route('bookings.store'), $this->payload())->assertRedirect();

        $this->post(route('bookings.store'), $this->payload(['customer_name' => 'Second Person', 'customer_phone' => '0198765432']))
            ->assertRedirect(route('bookings.create', ['service' => $this->service, 'date' => '2027-01-04']))
            ->assertSessionHas('error');

        $this->assertSame(1, Booking::count());
    }

    public function test_overlapping_slot_for_a_longer_service_is_rejected(): void
    {
        $long = Service::factory()->duration(60)->create();
        Booking::factory()->for($this->service)->at('2027-01-04 10:00')->create();

        // 09:30–10:30 would overlap the 10:00–10:30 booking.
        $this->post(route('bookings.store'), $this->payload(['service_id' => $long->id, 'starts_at' => '2027-01-04 09:30']))
            ->assertSessionHas('error');

        $this->assertSame(1, Booking::count());
    }

    public function test_slots_outside_hours_or_on_blocked_dates_are_rejected(): void
    {
        BlockedDate::factory()->create(['date' => '2027-01-05']);

        foreach (['2027-01-04 08:00', '2027-01-04 12:00', '2027-01-04 16:45', '2027-01-05 10:00', '2027-01-10 10:00', '2027-01-04 10:15'] as $start) {
            $this->post(route('bookings.store'), $this->payload(['starts_at' => $start]))->assertSessionHas('error');
        }

        $this->assertSame(0, Booking::count());
    }

    public function test_booking_input_is_validated(): void
    {
        $this->post(route('bookings.store'), $this->payload([
            'customer_name' => '',
            'customer_phone' => '12345',
            'customer_email' => 'not-an-email',
            'starts_at' => 'tomorrow',
        ]))->assertSessionHasErrors(['customer_name', 'customer_phone', 'customer_email', 'starts_at']);

        $inactive = Service::factory()->inactive()->create();
        $this->post(route('bookings.store'), $this->payload(['service_id' => $inactive->id]))
            ->assertSessionHasErrors('service_id');

        $this->assertSame(0, Booking::count());
    }
}
