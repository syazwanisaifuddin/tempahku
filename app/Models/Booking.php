<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Support\Money;
use App\Support\PhoneNumber;
use Carbon\CarbonImmutable;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 * @property BookingStatus $status
 */
#[Fillable([
    'reference', 'service_id', 'customer_name', 'customer_phone', 'customer_email',
    'notes', 'starts_at', 'ends_at', 'price_cents', 'status', 'cancelled_at',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'price_cents' => 'integer',
            'status' => BookingStatus::class,
        ];
    }

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Bookings that occupy their time slot (i.e. not cancelled).
     *
     * @param  Builder<Booking>  $query
     */
    public function scopeBlocking(Builder $query): void
    {
        $query->whereIn('status', BookingStatus::blockingValues());
    }

    /**
     * Bookings overlapping the half-open interval [$start, $end).
     *
     * @param  Builder<Booking>  $query
     */
    public function scopeOverlapping(Builder $query, CarbonImmutable $start, CarbonImmutable $end): void
    {
        $query->where('starts_at', '<', $end->toDateTimeString())
            ->where('ends_at', '>', $start->toDateTimeString());
    }

    /** @param Builder<Booking> $query */
    public function scopeOnDate(Builder $query, CarbonImmutable $date): void
    {
        $query->whereBetween('starts_at', [
            $date->startOfDay()->toDateTimeString(),
            $date->endOfDay()->toDateTimeString(),
        ]);
    }

    public static function generateReference(): string
    {
        do {
            // Avoids look-alike characters (0/O, 1/I) so references are easy to read over the phone.
            $reference = 'TK-'.Str::upper(substr(str_shuffle(str_repeat('ABCDEFGHJKLMNPQRSTUVWXYZ23456789', 3)), 0, 6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function formattedPrice(): string
    {
        return Money::format($this->price_cents);
    }

    public function formattedPhone(): string
    {
        return PhoneNumber::format($this->customer_phone);
    }

    public function canBeCancelledByCustomer(): bool
    {
        $cutoff = (int) config('tempahku.booking.cancel_cutoff_hours');

        return $this->status->isActive()
            && $this->starts_at->subHours($cutoff)->isFuture();
    }

    public function manageUrl(): string
    {
        return URL::temporarySignedRoute(
            'bookings.show',
            now()->addMinutes((int) config('tempahku.booking.manage_link_minutes')),
            ['booking' => $this->reference],
        );
    }

    /**
     * wa.me link that opens WhatsApp with a confirmation message to the business.
     */
    public function whatsappUrl(): string
    {
        $business = config('tempahku.business');

        $message = implode("\n", [
            "Hi {$business['name']}, I'd like to confirm my appointment.",
            '',
            "Ref: {$this->reference}",
            "Service: {$this->service->name}",
            'Date: '.$this->starts_at->format('l, j M Y'),
            'Time: '.$this->starts_at->format('g:i A'),
            "Name: {$this->customer_name}",
        ]);

        return 'https://wa.me/'.$business['whatsapp'].'?text='.rawurlencode($message);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }
}
