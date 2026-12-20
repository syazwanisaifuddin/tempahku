@extends('layouts.admin', ['title' => 'Booking '.$booking->reference])

@section('subtitle', 'Created '.$booking->created_at->format('j M Y, g:i A'))

@section('actions')
    <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">← All bookings</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        <section class="card">
            <dl class="divide-y divide-slate-100 text-sm">
                @foreach ([
                    'Customer' => $booking->customer_name,
                    'Phone' => $booking->formattedPhone(),
                    'Email' => $booking->customer_email ?: '—',
                    'Service' => $booking->service->name.' ('.$booking->service->formattedDuration().')',
                    'Date' => $booking->starts_at->format('l, j F Y'),
                    'Time' => $booking->starts_at->format('g:i A').' – '.$booking->ends_at->format('g:i A'),
                    'Price' => $booking->formattedPrice(),
                    'Notes' => $booking->notes ?: '—',
                ] as $label => $value)
                    <div class="grid gap-1 px-6 py-3.5 sm:grid-cols-3">
                        <dt class="text-slate-500">{{ $label }}</dt>
                        <dd class="font-medium text-slate-900 sm:col-span-2">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <aside class="card space-y-5 p-6">
            <div>
                <p class="text-sm text-slate-500">Status</p>
                <div class="mt-2 flex items-center gap-3"><x-status-badge :status="$booking->status" /><x-status-select :booking="$booking" /></div>
                @if ($booking->cancelled_at)
                    <p class="mt-2 text-xs text-slate-500">Cancelled {{ $booking->cancelled_at->format('j M Y, g:i A') }}</p>
                @endif
            </div>
            <div class="space-y-2 border-t border-slate-100 pt-5">
                <a href="https://wa.me/{{ $booking->customer_phone }}" target="_blank" rel="noopener" class="btn w-full bg-[#25D366] text-white hover:bg-[#1ebe5b]">WhatsApp customer</a>
                <a href="tel:+{{ $booking->customer_phone }}" class="btn-secondary w-full">Call {{ $booking->formattedPhone() }}</a>
            </div>
        </aside>
    </div>
@endsection
