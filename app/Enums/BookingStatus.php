<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Confirmed => 'Confirmed',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
            self::NoShow => 'No-show',
        };
    }

    /**
     * Tailwind classes for the status badge.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            self::Confirmed => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            self::Completed => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            self::Cancelled => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            self::NoShow => 'bg-orange-50 text-orange-700 ring-orange-600/20',
        };
    }

    /**
     * Statuses that occupy a time slot (everything except cancelled).
     *
     * @return list<string>
     */
    public static function blockingValues(): array
    {
        return [
            self::Pending->value,
            self::Confirmed->value,
            self::Completed->value,
            self::NoShow->value,
        ];
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed], true);
    }
}
