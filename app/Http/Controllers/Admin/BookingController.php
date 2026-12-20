<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Models\Booking;
use App\Models\Service;
use App\Services\BookingService;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::enum(BookingStatus::class)],
            'service' => ['nullable', 'integer'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $bookings = Booking::with('service')
            ->when($filters['q'] ?? null, function ($query, string $q) {
                $phone = PhoneNumber::normalize($q);
                $query->where(function ($w) use ($q, $phone) {
                    $w->where('reference', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%")
                        ->when(strlen($phone) >= 4, fn ($w) => $w->orWhere('customer_phone', 'like', "%{$phone}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['service'] ?? null, fn ($query, $id) => $query->where('service_id', $id))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->where('starts_at', '>=', "{$from} 00:00:00"))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->where('starts_at', '<=', "{$to} 23:59:59"))
            ->orderByDesc('starts_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'services' => Service::ordered()->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function show(Booking $booking): View
    {
        return view('admin.bookings.show', ['booking' => $booking->load('service')]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking, BookingService $service): RedirectResponse
    {
        $service->changeStatus($booking, $request->status());

        return back()->with('status', "Booking {$booking->reference} marked as {$booking->status->label()}.");
    }
}
