<?php

namespace App\Http\Controllers;

use App\Http\Requests\LookupBookingRequest;
use App\Models\Booking;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingLookupController extends Controller
{
    public function create(): View
    {
        return view('bookings.lookup');
    }

    public function store(LookupBookingRequest $request): RedirectResponse
    {
        $booking = Booking::query()
            ->where('reference', $request->validated('reference'))
            ->where('customer_phone', PhoneNumber::normalize($request->validated('phone')))
            ->first();

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['reference' => 'We couldn\'t find a booking with that reference and phone number.']);
        }

        return redirect()->to($booking->manageUrl());
    }
}
