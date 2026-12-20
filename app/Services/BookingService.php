<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingReceived;
use App\Notifications\NewBookingAlert;
use App\Support\PhoneNumber;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Throwable;

class BookingService
{
    public function __construct(private readonly SlotService $slots) {}

    /**
     * Create a booking, guarding against double-booking.
     *
     * Bookings for the same day are serialised with an atomic cache lock and the
     * slot is re-validated inside a transaction, so two customers submitting the
     * same slot at the same moment cannot both succeed.
     *
     * @param  array{customer_name: string, customer_phone: string, customer_email?: ?string, notes?: ?string}  $customer
     *
     * @throws SlotUnavailableException
     */
    public function create(Service $service, CarbonImmutable $startsAt, array $customer): Booking
    {
        $lock = Cache::lock('tempahku:booking:'.$startsAt->toDateString(), 10);

        $booking = $lock->block(5, function () use ($service, $startsAt, $customer) {
            return DB::transaction(function () use ($service, $startsAt, $customer) {
                if (! $service->is_active || ! $this->slots->isAvailable($service, $startsAt)) {
                    throw new SlotUnavailableException;
                }

                return Booking::create([
                    'reference' => Booking::generateReference(),
                    'service_id' => $service->id,
                    'customer_name' => trim($customer['customer_name']),
                    'customer_phone' => PhoneNumber::normalize($customer['customer_phone']),
                    'customer_email' => $customer['customer_email'] ?? null,
                    'notes' => $customer['notes'] ?? null,
                    'starts_at' => $startsAt,
                    'ends_at' => $startsAt->addMinutes($service->duration_minutes),
                    'price_cents' => $service->price_cents,
                    'status' => BookingStatus::Pending,
                ]);
            });
        });

        $this->sendNotifications($booking);

        return $booking;
    }

    public function cancel(Booking $booking): Booking
    {
        $booking->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => CarbonImmutable::now(),
        ]);

        return $booking;
    }

    public function changeStatus(Booking $booking, BookingStatus $status): Booking
    {
        if ($status === BookingStatus::Cancelled) {
            return $this->cancel($booking);
        }

        $booking->update(['status' => $status, 'cancelled_at' => null]);

        return $booking;
    }

    private function sendNotifications(Booking $booking): void
    {
        // A mail outage should never lose a booking, so failures are reported, not thrown.
        try {
            if ($booking->customer_email) {
                Notification::route('mail', [$booking->customer_email => $booking->customer_name])
                    ->notify(new BookingReceived($booking));
            }

            Notification::send(User::where('is_admin', true)->get(), new NewBookingAlert($booking));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
