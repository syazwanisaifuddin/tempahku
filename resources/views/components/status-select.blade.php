@props(['booking'])
<form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="inline">
    @csrf
    @method('PATCH')
    <label class="sr-only" for="status-{{ $booking->id }}">Status for {{ $booking->reference }}</label>
    <select id="status-{{ $booking->id }}" name="status" onchange="this.form.submit()"
            class="rounded-lg border-0 bg-slate-50 py-1.5 pl-2.5 pr-8 text-xs font-semibold text-slate-700 ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-600">
        @foreach (\App\Enums\BookingStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected($booking->status === $status)>{{ $status->label() }}</option>
        @endforeach
    </select>
    <noscript><button class="ml-1 text-xs font-semibold text-brand-700">Save</button></noscript>
</form>
