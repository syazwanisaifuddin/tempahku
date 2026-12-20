<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to admin users whenever a customer books online.
 */
class NewBookingAlert extends Notification
{
    use Queueable;

    public function __construct(public readonly Booking $booking) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $b = $this->booking;

        return (new MailMessage)
            ->subject("New booking {$b->reference}: {$b->service->name}, ".$b->starts_at->format('j M, g:i A'))
            ->greeting('New online booking')
            ->line("**Customer:** {$b->customer_name} ({$b->formattedPhone()})")
            ->line("**Service:** {$b->service->name}")
            ->line('**When:** '.$b->starts_at->format('l, j F Y \a\t g:i A'))
            ->when($b->notes, fn (MailMessage $m) => $m->line("**Notes:** {$b->notes}"))
            ->action('Open in admin', route('admin.bookings.show', $b));
    }
}
