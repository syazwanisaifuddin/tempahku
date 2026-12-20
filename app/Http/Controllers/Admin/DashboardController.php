<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = CarbonImmutable::today();

        $todayBookings = Booking::with('service')
            ->onDate($today)
            ->orderBy('starts_at')
            ->get();

        $monthRevenue = Booking::query()
            ->where('status', BookingStatus::Completed)
            ->whereBetween('starts_at', [$today->startOfMonth()->toDateTimeString(), $today->endOfMonth()->toDateTimeString()])
            ->sum('price_cents');

        // Bookings per day for the next 7 days, for the mini bar chart.
        $week = collect(range(0, 6))->map(function (int $i) use ($today) {
            $day = $today->addDays($i);

            return [
                'date' => $day,
                'count' => Booking::blocking()->onDate($day)->count(),
            ];
        });

        return view('admin.dashboard', [
            'todayBookings' => $todayBookings,
            'stats' => [
                'today' => $todayBookings->where('status', '!=', BookingStatus::Cancelled)->count(),
                'upcoming' => Booking::whereIn('status', [BookingStatus::Pending, BookingStatus::Confirmed])
                    ->where('starts_at', '>=', now()->toDateTimeString())
                    ->count(),
                'pending' => Booking::where('status', BookingStatus::Pending)
                    ->where('starts_at', '>=', now()->toDateTimeString())
                    ->count(),
                'revenue' => Money::format((int) $monthRevenue),
            ],
            'week' => $week,
            'weekMax' => max(1, $week->max('count')),
            'recent' => Booking::with('service')->latest()->limit(5)->get(),
        ]);
    }
}
