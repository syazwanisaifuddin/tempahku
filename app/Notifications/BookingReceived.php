<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent to the customer right after they book.
 */
class BookingReceived extends Notification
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
        $business = config('tempahku.business.name');

        return (new MailMessage)
            ->subject("Booking received: {$b->reference} – {$business}")
            ->greeting("Hi {$b->customer_name},")
            ->line("Thanks for booking with {$business}. Here are your appointment details:")
            ->line("**Reference:** {$b->reference}")
            ->line("**Service:** {$b->service->name} ({$b->service->formattedDuration()})")
            ->line('**When:** '.$b->starts_at->format('l, j F Y \a\t g:i A'))
            ->line("**Price:** {$b->formattedPrice()}")
            ->action('View or cancel booking', $b->manageUrl())
            ->line('Tip: tap "Confirm via WhatsApp" on the booking page so we can confirm your slot faster.');
    }
}
