<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlockedDateRequest;
use App\Http\Requests\Admin\BusinessHoursRequest;
use App\Models\BlockedDate;
use App\Models\BusinessHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AvailabilityController extends Controller
{
    public function edit(): View
    {
        $hours = BusinessHour::all()->keyBy('day_of_week');

        // Monday first, Sunday last.
        $days = collect([1, 2, 3, 4, 5, 6, 0])->map(fn (int $d) => $hours->get($d) ?? new BusinessHour([
            'day_of_week' => $d,
            'is_open' => false,
        ]));

        return view('admin.availability', [
            'days' => $days,
            'blockedDates' => BlockedDate::where('date', '>=', today()->toDateString())->orderBy('date')->get(),
        ]);
    }

    public function updateHours(BusinessHoursRequest $request): RedirectResponse
    {
        foreach ($request->validated('days') as $day => $row) {
            $isOpen = (bool) ($row['is_open'] ?? false);

            BusinessHour::updateOrCreate(
                ['day_of_week' => (int) $day],
                [
                    'is_open' => $isOpen,
                    'opens_at' => $isOpen ? $row['opens_at'] : null,
                    'closes_at' => $isOpen ? $row['closes_at'] : null,
                    'break_starts_at' => $isOpen ? ($row['break_starts_at'] ?? null) : null,
                    'break_ends_at' => $isOpen ? ($row['break_ends_at'] ?? null) : null,
                ],
            );
        }

        return redirect()->route('admin.availability.edit')->with('status', 'Business hours saved.');
    }

    public function storeBlockedDate(BlockedDateRequest $request): RedirectResponse
    {
        BlockedDate::create($request->validated());

        return redirect()->route('admin.availability.edit')->with('status', 'Date blocked. Customers can no longer book on that day.');
    }

    public function destroyBlockedDate(BlockedDate $blockedDate): RedirectResponse
    {
        $blockedDate->delete();

        return redirect()->route('admin.availability.edit')->with('status', 'Blocked date removed.');
    }
}
