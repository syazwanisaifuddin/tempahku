<?php

namespace App\Http\Controllers;

use App\Exceptions\SlotUnavailableException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\BookingService;
use App\Services\SlotService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function __construct(
        private readonly SlotService $slots,
        private readonly BookingService $bookings,
    ) {}

    /**
     * Step 1: pick a date and an available time slot.
     */
    public function create(Request $request, Service $service): View
    {
        abort_unless($service->is_active, 404);

        $dates = $this->slots->bookableDates();
        $date = $this->parseDate($request->query('date'))
            ?? $this->firstDateWithSlots($service, $dates->where('open', true)->pluck('date'))
            ?? CarbonImmutable::today();

        return view('bookings.create', [
            'service' => $service,
            'dates' => $dates,
            'selectedDate' => $date,
            'slots' => $this->slots->availableSlots($service, $date),
        ]);
    }

    /**
     * Step 2: enter contact details for the chosen slot.
     */
    public function details(Request $request, Service $service): View|RedirectResponse
    {
        abort_unless($service->is_active, 404);

        $start = $this->parseStart($request->query('start'));

        if (! $start || ! $this->slots->isAvailable($service, $start)) {
            return redirect()
                ->route('bookings.create', ['service' => $service, 'date' => $start?->toDateString()])
                ->with('error', 'That time slot is no longer available. Please pick another one.');
        }

        return view('bookings.details', [
            'service' => $service,
            'start' => $start,
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $service = Service::findOrFail($request->validated('service_id'));

        try {
            $booking = $this->bookings->create($service, $request->startsAt(), $request->validated());
        } catch (SlotUnavailableException $e) {
            return redirect()
                ->route('bookings.create', ['service' => $service, 'date' => $request->startsAt()->toDateString()])
                ->with('error', $e->getMessage());
        }

        return redirect()->to($booking->manageUrl())->with('just_booked', true);
    }

    /**
     * Confirmation / manage page (signed URL).
     */
    public function show(Booking $booking): View
    {
        $booking->load('service');

        return view('bookings.show', [
            'booking' => $booking,
            'justBooked' => session('just_booked', false),
        ]);
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        if (! $booking->canBeCancelledByCustomer()) {
            return back()->with('error', 'This booking can no longer be cancelled online. Please contact us directly.');
        }

        $this->bookings->cancel($booking);

        return redirect()->to($booking->manageUrl())->with('status', 'Your booking has been cancelled.');
    }

    /**
     * @param  iterable<CarbonImmutable>  $openDates
     */
    private function firstDateWithSlots(Service $service, iterable $openDates): ?CarbonImmutable
    {
        foreach ($openDates as $date) {
            if ($this->slots->availableSlots($service, $date)->isNotEmpty()) {
                return $date;
            }
        }

        return null;
    }

    private function parseDate(?string $value): ?CarbonImmutable
    {
        if (! $value) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!Y-m-d', $value) ?: null;
        } catch (Throwable) {
            return null;
        }
    }

    private function parseStart(?string $value): ?CarbonImmutable
    {
        if (! $value) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d H:i', $value)?->startOfMinute() ?: null;
        } catch (Throwable) {
            return null;
        }
    }
}
