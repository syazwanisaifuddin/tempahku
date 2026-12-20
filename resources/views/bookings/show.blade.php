@extends('layouts.public', ['title' => 'Booking '.$booking->reference])

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        <x-flash />

        @if ($justBooked)
            <div class="text-center">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-emerald-100 text-emerald-700">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-900">You're booked in!</h1>
                <p class="mt-2 text-slate-600">We've reserved your slot. Tap below to confirm with us on WhatsApp.</p>
            </div>
        @else
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Your booking</h1>
        @endif

        <div class="card mt-8 overflow-hidden">
            <div class="flex items-center justify-between gap-4 bg-slate-900 px-6 py-5 text-white">
                <div>
                    <p class="text-xs uppercase tracking-wider text-slate-400">Booking reference</p>
                    <p class="mt-1 font-mono text-2xl font-bold tracking-wider">{{ $booking->reference }}</p>
                </div>
                <x-status-badge :status="$booking->status" />
            </div>

            <dl class="divide-y divide-slate-100 text-sm">
                @foreach ([
                    'Service' => $booking->service->name,
                    'Date' => $booking->starts_at->format('l, j F Y'),
                    'Time' => $booking->starts_at->format('g:i A').' – '.$booking->ends_at->format('g:i A'),
                    'Name' => $booking->customer_name,
                    'Phone' => $booking->formattedPhone(),
                    'Price' => $booking->formattedPrice(),
                ] as $label => $value)
                    <div class="flex justify-between gap-4 px-6 py-3.5">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $value }}</dd>
                    </div>
                @endforeach
                @if ($booking->notes)
                    <div class="px-6 py-3.5"><dt class="text-slate-500">Notes</dt><dd class="mt-1 text-slate-900">{{ $booking->notes }}</dd></div>
                @endif
            </dl>

            @if ($booking->status->isActive())
                <div class="space-y-3 border-t border-slate-100 bg-slate-50 px-6 py-5">
                    <a href="{{ $booking->whatsappUrl() }}" target="_blank" rel="noopener"
                       class="btn w-full bg-[#25D366] py-3 text-base text-white shadow-sm hover:bg-[#1ebe5b]">
                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.6-.92-2.2-.24-.58-.49-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.08.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35zM12.05 21.5h-.01a9.4 9.4 0 01-4.8-1.31l-.34-.2-3.56.93.95-3.47-.22-.36a9.4 9.4 0 01-1.44-5.01c0-5.2 4.23-9.43 9.44-9.43a9.38 9.38 0 016.67 2.77 9.37 9.37 0 012.76 6.67c0 5.2-4.24 9.43-9.45 9.43zm8.03-17.46A11.27 11.27 0 0012.05.72C5.8.72.7 5.8.7 12.07c0 2 .52 3.95 1.52 5.67L.6 23.68l6.08-1.6a11.33 11.33 0 005.37 1.37h.01c6.26 0 11.35-5.09 11.35-11.35 0-3.03-1.18-5.88-3.33-8.03z"/></svg>
                        Confirm via WhatsApp
                    </a>
                    @if ($booking->canBeCancelledByCustomer())
                        <form method="POST" action="{{ URL::temporarySignedRoute('bookings.cancel', now()->addHour(), ['booking' => $booking->reference]) }}"
                              onsubmit="return confirm('Cancel this booking? This cannot be undone.')">
                            @csrf
                            <button type="submit" class="btn-danger w-full">Cancel booking</button>
                        </form>
                    @else
                        <p class="text-center text-xs text-slate-500">Online cancellation closes {{ config('tempahku.booking.cancel_cutoff_hours') }} hours before your appointment. Please call {{ config('tempahku.business.phone') }}.</p>
                    @endif
                </div>
            @endif
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            Save your reference <span class="font-mono font-semibold text-slate-700">{{ $booking->reference }}</span>. You can look up this booking anytime with your phone number on the
            <a href="{{ route('lookup.create') }}" class="font-medium text-brand-700 hover:underline">My booking</a> page.
        </p>
    </div>
@endsection
