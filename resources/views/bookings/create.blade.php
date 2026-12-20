@extends('layouts.public', ['title' => 'Book '.$service->name])

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}#services" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                All services
            </a>
            <x-steps :current="2" />
        </div>

        <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Pick a date &amp; time</h1>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="min-w-0">
                <x-flash />

                {{-- Date strip --}}
                <section class="card p-5">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-slate-900">{{ $selectedDate->format('F Y') }}</h2>
                        <p class="text-xs text-slate-500">Up to {{ config('tempahku.booking.max_days_ahead') }} days ahead</p>
                    </div>
                    <div class="-mx-1 mt-4 flex gap-2 overflow-x-auto px-1 pb-2">
                        @foreach ($dates as $d)
                            @php($isSelected = $d['date']->isSameDay($selectedDate))
                            @if ($d['open'])
                                <a href="{{ route('bookings.create', ['service' => $service, 'date' => $d['date']->toDateString()]) }}"
                                   @class([
                                       'flex w-16 shrink-0 flex-col items-center rounded-xl py-2.5 text-center transition',
                                       'bg-brand-700 text-white shadow-md' => $isSelected,
                                       'bg-slate-50 text-slate-700 ring-1 ring-slate-200 hover:ring-brand-500' => ! $isSelected,
                                   ])
                                   @if ($isSelected) aria-current="date" @endif>
                                    <span @class(['text-[11px] font-semibold uppercase', 'text-brand-100' => $isSelected, 'text-slate-500' => ! $isSelected])>{{ $d['date']->isToday() ? 'Today' : $d['date']->format('D') }}</span>
                                    <span class="text-xl font-bold">{{ $d['date']->format('j') }}</span>
                                    <span @class(['text-[11px]', 'text-brand-100' => $isSelected, 'text-slate-500' => ! $isSelected])>{{ $d['date']->format('M') }}</span>
                                </a>
                            @else
                                <span class="flex w-16 shrink-0 cursor-not-allowed flex-col items-center rounded-xl py-2.5 text-center text-slate-300 ring-1 ring-slate-100" title="Closed">
                                    <span class="text-[11px] font-semibold uppercase">{{ $d['date']->format('D') }}</span>
                                    <span class="text-xl font-bold line-through">{{ $d['date']->format('j') }}</span>
                                    <span class="text-[11px]">Closed</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </section>

                {{-- Slots --}}
                <section class="card mt-6 p-5">
                    <div class="flex items-baseline justify-between">
                        <h2 class="font-semibold text-slate-900">{{ $selectedDate->format('l, j F') }}</h2>
                        <p class="text-sm text-slate-500">{{ $slots->count() }} {{ Str::plural('slot', $slots->count()) }} available</p>
                    </div>

                    @php($groups = $slots->groupBy(fn ($s) => $s->hour < 12 ? 'Morning' : ($s->hour < 17 ? 'Afternoon' : 'Evening')))

                    @forelse ($groups as $label => $group)
                        <div class="mt-5">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</h3>
                            <div class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-4 xl:grid-cols-6">
                                @foreach ($group as $slot)
                                    <a href="{{ route('bookings.details', ['service' => $service, 'start' => $slot->format('Y-m-d H:i')]) }}"
                                       class="rounded-xl bg-white py-2.5 text-center text-sm font-semibold text-brand-800 ring-1 ring-brand-200 transition hover:bg-brand-700 hover:text-white hover:ring-brand-700">
                                        {{ $slot->format('g:i A') }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="mt-6 rounded-xl border border-dashed border-slate-300 px-6 py-10 text-center">
                            <p class="font-medium text-slate-900">No free slots on this day</p>
                            <p class="mt-1 text-sm text-slate-500">We're fully booked or closed. Please try another date.</p>
                        </div>
                    @endforelse
                </section>
            </div>

            <x-service-summary :service="$service" />
        </div>
    </div>
@endsection
