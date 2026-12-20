@extends('layouts.admin', ['title' => 'Dashboard'])

@section('subtitle', now()->format('l, j F Y'))

@section('actions')
    <a href="{{ route('home') }}" target="_blank" class="btn-secondary">Open booking page ↗</a>
@endsection

@section('content')
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['Today', $stats['today'], 'appointments', 'text-brand-700 bg-brand-50'],
            ['Upcoming', $stats['upcoming'], 'pending + confirmed', 'text-sky-700 bg-sky-50'],
            ['Awaiting confirmation', $stats['pending'], 'pending bookings', 'text-amber-700 bg-amber-50'],
            ['Revenue this month', $stats['revenue'], 'from completed visits', 'text-emerald-700 bg-emerald-50'],
        ] as [$label, $value, $hint, $tone])
            <div class="card p-5">
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
                <p class="mt-2 inline-flex rounded-md px-2 py-0.5 text-xs font-medium {{ $tone }}">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_22rem]">
        <section class="card">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Today's schedule</h2>
                <a href="{{ route('admin.bookings.index', ['from' => today()->toDateString(), 'to' => today()->toDateString()]) }}" class="text-sm font-medium text-brand-700 hover:underline">View all</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($todayBookings as $booking)
                    <li class="flex flex-wrap items-center gap-4 px-6 py-4">
                        <div class="w-20 shrink-0">
                            <p class="font-semibold text-slate-900">{{ $booking->starts_at->format('g:i A') }}</p>
                            <p class="text-xs text-slate-500">{{ $booking->service->duration_minutes }} min</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="font-medium text-slate-900 hover:text-brand-700">{{ $booking->customer_name }}</a>
                            <p class="truncate text-sm text-slate-500">{{ $booking->service->name }} · {{ $booking->formattedPhone() }}</p>
                        </div>
                        <x-status-select :booking="$booking" />
                    </li>
                @empty
                    <li class="px-6 py-12 text-center text-sm text-slate-500">No appointments today.</li>
                @endforelse
            </ul>
        </section>

        <div class="space-y-6">
            <section class="card p-6">
                <h2 class="font-semibold text-slate-900">Next 7 days</h2>
                <div class="mt-5 flex h-36 items-end gap-2">
                    @foreach ($week as $day)
                        <div class="flex flex-1 flex-col items-center gap-2">
                            <span class="text-xs font-semibold text-slate-700">{{ $day['count'] }}</span>
                            <div class="w-full rounded-md {{ $loop->first ? 'bg-brand-600' : 'bg-brand-200' }}" style="height: {{ max(4, round($day['count'] / $weekMax * 96)) }}px"></div>
                            <span class="text-[11px] text-slate-500">{{ $day['date']->format('D') }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <h2 class="border-b border-slate-100 px-6 py-4 font-semibold text-slate-900">Latest bookings</h2>
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach ($recent as $booking)
                        <li class="flex items-center justify-between gap-3 px-6 py-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="font-medium text-slate-900 hover:text-brand-700">{{ $booking->customer_name }}</a>
                                <p class="truncate text-xs text-slate-500">{{ $booking->starts_at->format('j M, g:i A') }} · {{ $booking->service->name }}</p>
                            </div>
                            <x-status-badge :status="$booking->status" />
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
