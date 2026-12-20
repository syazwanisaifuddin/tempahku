@extends('layouts.admin', ['title' => 'Bookings'])

@section('subtitle', $bookings->total().' '.Str::plural('booking', $bookings->total()).' found')

@section('content')
    <form method="GET" class="card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr_1fr_auto]">
        <input name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="Search name, phone or ref" aria-label="Search">
        <select name="status" class="input" aria-label="Status">
            <option value="">All statuses</option>
            @foreach (\App\Enums\BookingStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <select name="service" class="input" aria-label="Service">
            <option value="">All services</option>
            @foreach ($services as $service)
                <option value="{{ $service->id }}" @selected((int) ($filters['service'] ?? 0) === $service->id)>{{ $service->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="input" aria-label="From date">
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="input" aria-label="To date">
        <div class="flex gap-2">
            <button class="btn-primary">Filter</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Reference</th>
                        <th class="px-5 py-3">Customer</th>
                        <th class="px-5 py-3">Service</th>
                        <th class="px-5 py-3">Date &amp; time</th>
                        <th class="px-5 py-3 text-right">Price</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-slate-50/60">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="font-mono font-semibold text-brand-700 hover:underline">{{ $booking->reference }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-slate-900">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->formattedPhone() }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $booking->service->name }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="text-slate-900">{{ $booking->starts_at->format('D, j M Y') }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->starts_at->format('g:i A') }} – {{ $booking->ends_at->format('g:i A') }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium text-slate-900">{{ $booking->formattedPrice() }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5"><x-status-select :booking="$booking" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">No bookings match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $bookings->links('partials.pagination') }}</div>
@endsection
