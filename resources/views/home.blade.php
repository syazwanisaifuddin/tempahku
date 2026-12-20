@extends('layouts.public')

@section('content')
    @php($business = config('tempahku.business'))

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(60rem_30rem_at_80%_-10%,var(--color-brand-100),transparent)]"></div>
        <div class="relative mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.25fr_1fr] lg:items-center lg:py-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800 ring-1 ring-brand-100">
                    <span class="size-1.5 rounded-full bg-brand-500"></span> Online booking open · no queue
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                    Book your visit in<br class="hidden sm:block"> <span class="text-brand-700">under a minute.</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    {{ $business['tagline'] }} Choose a service, pick a time that suits you and get an instant booking reference.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#services" class="btn-primary px-5 py-3 text-base">Choose a service</a>
                    <a href="{{ route('lookup.create') }}" class="btn-secondary px-5 py-3 text-base">Manage my booking</a>
                </div>
                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-6 border-t border-slate-200 pt-6 text-sm">
                    <div><dt class="text-slate-500">Services</dt><dd class="mt-1 text-xl font-bold text-slate-900">{{ $services->count() }}</dd></div>
                    <div><dt class="text-slate-500">From</dt><dd class="mt-1 text-xl font-bold text-slate-900">{{ \App\Support\Money::format((int) $services->min('price_cents')) }}</dd></div>
                    <div><dt class="text-slate-500">Open</dt><dd class="mt-1 text-xl font-bold text-slate-900">{{ $hours->where('is_open', true)->count() }} days</dd></div>
                </dl>
            </div>

            <div class="card p-6 sm:p-7">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Visit us</h2>
                <ul class="mt-5 space-y-5 text-sm">
                    <li class="flex gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg></span>
                        <div><p class="font-semibold text-slate-900">Address</p><p class="text-slate-600">{{ $business['address'] }}</p></div>
                    </li>
                    <li class="flex gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg></span>
                        <div><p class="font-semibold text-slate-900">Phone &amp; WhatsApp</p><p class="text-slate-600">{{ $business['phone'] }} · <a class="font-medium text-brand-700 hover:underline" href="https://wa.me/{{ $business['whatsapp'] }}">Chat on WhatsApp</a></p></div>
                    </li>
                    <li class="flex gap-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-700"><svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                        @php($todayHours = $hours->firstWhere('day_of_week', now()->dayOfWeek))
                        <div><p class="font-semibold text-slate-900">Today</p>
                            <p class="text-slate-600">
                                @if ($todayHours?->is_open)
                                    {{ \App\Models\BusinessHour::display($todayHours->opens_at) }} – {{ \App\Models\BusinessHour::display($todayHours->closes_at) }}
                                @else
                                    Closed
                                @endif
                            </p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:px-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-brand-700">Step 1 of 3</p>
                <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Choose a service</h2>
            </div>
            <p class="text-sm text-slate-500">All prices in Malaysian Ringgit (RM).</p>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <article class="card group flex flex-col p-6 transition hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-200">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="text-lg font-semibold text-slate-900">{{ $service->name }}</h3>
                        <span class="shrink-0 rounded-lg bg-slate-900 px-2.5 py-1 text-sm font-bold text-white">{{ $service->formattedPrice() }}</span>
                    </div>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $service->description }}</p>
                    <div class="mt-6 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $service->formattedDuration() }}
                        </span>
                        <a href="{{ route('bookings.create', $service) }}" class="btn-primary">
                            Book
                            <svg class="size-4 transition group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <p class="text-slate-500">No services are available for online booking right now.</p>
            @endforelse
        </div>
    </section>

    {{-- How it works + hours --}}
    <section id="hours" class="border-t border-slate-200 bg-white scroll-mt-20">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">How it works</h2>
                <ol class="mt-6 space-y-5">
                    @foreach ([
                        ['Pick a service', 'See the duration and price up front, no surprises.'],
                        ['Choose a time', 'Only genuinely free slots are shown, so no double-booking.'],
                        ['Get your reference', 'Confirm on WhatsApp in one tap, or cancel online anytime.'],
                    ] as $i => [$heading, $text])
                        <li class="flex gap-4">
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-700 text-sm font-bold text-white">{{ $i + 1 }}</span>
                            <div><p class="font-semibold text-slate-900">{{ $heading }}</p><p class="text-sm text-slate-600">{{ $text }}</p></div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Opening hours</h2>
                <dl class="card mt-6 divide-y divide-slate-100 text-sm">
                    @foreach ($hours as $day)
                        <div @class(['flex items-center justify-between px-5 py-3', 'bg-brand-50/60' => $day->day_of_week === now()->dayOfWeek])>
                            <dt class="font-medium text-slate-900">{{ $day->dayName() }}</dt>
                            <dd class="text-right text-slate-600">
                                @if ($day->is_open)
                                    {{ \App\Models\BusinessHour::display($day->opens_at) }} – {{ \App\Models\BusinessHour::display($day->closes_at) }}
                                    @if ($day->hasBreak())
                                        <span class="block text-xs text-slate-400">Break {{ \App\Models\BusinessHour::display($day->break_starts_at) }} – {{ \App\Models\BusinessHour::display($day->break_ends_at) }}</span>
                                    @endif
                                @else
                                    <span class="font-medium text-rose-600">Closed</span>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>
@endsection
