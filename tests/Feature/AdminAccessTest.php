<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function adminPages(): array
    {
        return [
            'dashboard' => ['/admin'],
            'bookings' => ['/admin/bookings'],
            'services' => ['/admin/services'],
            'new service' => ['/admin/services/create'],
            'availability' => ['/admin/availability'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_guests_are_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
    }

    #[DataProvider('adminPages')]
    public function test_non_admin_users_are_forbidden(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    #[DataProvider('adminPages')]
    public function test_admins_can_open_admin_pages(string $url): void
    {
        $this->seedStandardHours();
        Booking::factory()->count(3)->create();

        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@example.com']);

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_only_admins_can_change_booking_status(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
            ->assertForbidden();
        $this->assertSame(BookingStatus::Pending, $booking->fresh()->status);

        $this->actingAs(User::factory()->admin()->create())
            ->patch(route('admin.bookings.status', $booking), ['status' => 'no_show'])
            ->assertRedirect();
        $this->assertSame(BookingStatus::NoShow, $booking->fresh()->status);

        $this->patch(route('admin.bookings.status', $booking), ['status' => 'bogus'])->assertSessionHasErrors('status');
    }

    public function test_admin_can_filter_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->create(['customer_name' => 'Tan Wei Ling', 'status' => BookingStatus::Confirmed]);
        Booking::factory()->create(['customer_name' => 'Rajesh Kumar', 'status' => BookingStatus::Pending]);

        $this->actingAs($admin)->get('/admin/bookings?status=confirmed')
            ->assertOk()->assertSee('Tan Wei Ling')->assertDontSee('Rajesh Kumar');

        $this->get('/admin/bookings?q=rajesh')
            ->assertOk()->assertSee('Rajesh Kumar')->assertDontSee('Tan Wei Ling');
    }

    public function test_admin_can_manage_services(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.services.store'), [
            'name' => 'Hair Cut & Wash',
            'duration_minutes' => 45,
            'price' => '38.50',
            'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::sole();
        $this->assertSame('hair-cut-wash', $service->slug);
        $this->assertSame(3850, $service->price_cents);

        $this->put(route('admin.services.update', $service), [
            'name' => 'Hair Cut & Wash',
            'duration_minutes' => 60,
            'price' => '45',
            'is_active' => '0',
        ])->assertRedirect();
        $this->assertFalse($service->fresh()->is_active);
        $this->assertSame(4500, $service->fresh()->price_cents);

        // Services with bookings are hidden rather than deleted.
        Booking::factory()->for($service)->create();
        $this->delete(route('admin.services.destroy', $service))->assertRedirect();
        $this->assertModelExists($service);
    }

    public function test_admin_can_set_hours_and_block_dates(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $days = [];
        foreach (range(0, 6) as $d) {
            $days[$d] = $d === 0
                ? ['is_open' => '0']
                : ['is_open' => '1', 'opens_at' => '10:00', 'closes_at' => '19:00', 'break_starts_at' => '13:00', 'break_ends_at' => '14:00'];
        }

        $this->put(route('admin.availability.hours'), ['days' => $days])->assertRedirect();
        $this->assertSame(7, BusinessHour::count());
        $this->assertFalse(BusinessHour::where('day_of_week', 0)->value('is_open'));
        $this->assertSame('10:00', substr(BusinessHour::where('day_of_week', 1)->value('opens_at'), 0, 5));

        // Closing before opening is rejected.
        $days[1]['closes_at'] = '08:00';
        $this->put(route('admin.availability.hours'), ['days' => $days])->assertSessionHasErrors('days.1.closes_at');

        $this->post(route('admin.blocked-dates.store'), ['date' => now()->addDays(3)->toDateString(), 'reason' => 'Hari Raya'])
            ->assertRedirect();
        $this->assertSame(1, BlockedDate::count());
    }
}
