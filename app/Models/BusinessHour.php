<?php

namespace App\Models;

use Database\Factories\BusinessHourFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['day_of_week', 'is_open', 'opens_at', 'closes_at', 'break_starts_at', 'break_ends_at'])]
class BusinessHour extends Model
{
    /** @use HasFactory<BusinessHourFactory> */
    use HasFactory;

    public const DAY_NAMES = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'is_open' => 'boolean',
        ];
    }

    public function dayName(): string
    {
        return self::DAY_NAMES[$this->day_of_week];
    }

    public function hasBreak(): bool
    {
        return filled($this->break_starts_at) && filled($this->break_ends_at);
    }

    /**
     * "HH:MM" without seconds, for form inputs and display.
     */
    public static function hm(?string $time): ?string
    {
        return $time ? substr($time, 0, 5) : null;
    }

    public static function display(?string $time): string
    {
        return $time ? date('g:i A', strtotime($time)) : '';
    }
}
