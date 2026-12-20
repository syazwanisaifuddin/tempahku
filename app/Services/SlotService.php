<?php

namespace App\Services;

use App\Models\BlockedDate;
use App\Models\Booking;
use App\Models\BusinessHour;
use App\Models\Service;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Works out which start times a customer can book for a service on a given day.
 *
 * A slot is available when:
 *  - the day is inside the booking window and not a blocked date (holiday),
 *  - the business is open that weekday,
 *  - the whole appointment [start, start + duration) fits inside opening hours,
 *  - it does not overlap the break (e.g. lunch / Friday prayers),
 *  - it does not overlap any existing non-cancelled booking,
 *  - it starts at least `min_notice_minutes` from now.
 *
 * The business is modelled as a single resource (one practitioner / chair),
 * so any overlapping booking blocks the slot regardless of service.
 */
class SlotService
{
    /**
     * @return Collection<int, CarbonImmutable>
     */
    public function availableSlots(Service $service, CarbonImmutable $date): Collection
    {
        $date = $date->setTimezone(config('app.timezone'))->startOfDay();

        if (! $this->isWithinBookingWindow($date) || $this->isBlocked($date)) {
            return collect();
        }

        $hours = $this->hoursFor($date);

        if (! $hours || ! $hours->is_open || ! $hours->opens_at || ! $hours->closes_at) {
            return collect();
        }

        $open = $date->setTimeFromTimeString($hours->opens_at);
        $close = $date->setTimeFromTimeString($hours->closes_at);

        $breakStart = $hours->hasBreak() ? $date->setTimeFromTimeString($hours->break_starts_at) : null;
        $breakEnd = $hours->hasBreak() ? $date->setTimeFromTimeString($hours->break_ends_at) : null;

        $earliestStart = CarbonImmutable::now()->addMinutes((int) config('tempahku.booking.min_notice_minutes'));
        $interval = max(5, (int) config('tempahku.booking.slot_interval_minutes'));
        $duration = $service->duration_minutes;

        $taken = Booking::query()
            ->blocking()
            ->overlapping($open, $close)
            ->get(['starts_at', 'ends_at']);

        $slots = collect();

        for ($start = $open; $start->addMinutes($duration)->lte($close); $start = $start->addMinutes($interval)) {
            $end = $start->addMinutes($duration);

            if ($start->lt($earliestStart)) {
                continue;
            }

            if ($breakStart && $this->overlaps($start, $end, $breakStart, $breakEnd)) {
                continue;
            }

            $clashes = $taken->contains(fn (Booking $b) => $this->overlaps($start, $end, $b->starts_at, $b->ends_at));

            if (! $clashes) {
                $slots->push($start);
            }
        }

        return $slots;
    }

    public function isAvailable(Service $service, CarbonImmutable $start): bool
    {
        return $this->availableSlots($service, $start)
            ->contains(fn (CarbonImmutable $slot) => $slot->equalTo($start));
    }

    /**
     * Upcoming dates customers can pick from, with an "open" flag for the date strip.
     *
     * @return Collection<int, array{date: CarbonImmutable, open: bool}>
     */
    public function bookableDates(): Collection
    {
        $today = CarbonImmutable::today();
        $blocked = BlockedDate::query()
            ->whereBetween('date', [$today->toDateString(), $today->addDays($this->maxDaysAhead())->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => $d->format('Y-m-d'))
            ->all();
        $hours = BusinessHour::all()->keyBy('day_of_week');

        return collect(range(0, $this->maxDaysAhead()))->map(function (int $offset) use ($today, $blocked, $hours) {
            $date = $today->addDays($offset);
            $day = $hours->get($date->dayOfWeek);

            return [
                'date' => $date,
                'open' => $day?->is_open && ! in_array($date->toDateString(), $blocked, true),
            ];
        });
    }

    public function isWithinBookingWindow(CarbonImmutable $date): bool
    {
        $today = CarbonImmutable::today();

        return $date->gte($today) && $date->lte($today->addDays($this->maxDaysAhead()));
    }

    private function isBlocked(CarbonImmutable $date): bool
    {
        return BlockedDate::whereDate('date', $date->toDateString())->exists();
    }

    private function hoursFor(CarbonImmutable $date): ?BusinessHour
    {
        return BusinessHour::where('day_of_week', $date->dayOfWeek)->first();
    }

    private function overlaps(CarbonImmutable $aStart, CarbonImmutable $aEnd, CarbonImmutable $bStart, CarbonImmutable $bEnd): bool
    {
        return $aStart->lt($bEnd) && $aEnd->gt($bStart);
    }

    private function maxDaysAhead(): int
    {
        return (int) config('tempahku.booking.max_days_ahead');
    }
}
