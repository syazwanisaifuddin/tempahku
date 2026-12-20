@extends('layouts.public', ['title' => 'Your details'])

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('bookings.create', ['service' => $service, 'date' => $start->toDateString()]) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-900">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Change time
            </a>
            <x-steps :current="3" />
        </div>

        <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900">Your details</h1>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_20rem]">
            <form method="POST" action="{{ route('bookings.store') }}" class="card space-y-5 p-6 sm:p-8">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                <input type="hidden" name="starts_at" value="{{ $start->format('Y-m-d H:i') }}">

                @error('starts_at')<p class="field-error">{{ $message }}</p>@enderror

                <div>
                    <label for="customer_name" class="label">Full name</label>
                    <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" class="input" required autocomplete="name" placeholder="e.g. Siti Aminah binti Ahmad">
                    @error('customer_name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="customer_phone" class="label">Phone (WhatsApp)</label>
                        <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" class="input" required autocomplete="tel" placeholder="012-345 6789">
                        @error('customer_phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="customer_email" class="label">Email <span class="font-normal text-slate-400">(optional)</span></label>
                        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" class="input" autocomplete="email" placeholder="you@example.com">
                        @error('customer_email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="label">Notes for us <span class="font-normal text-slate-400">(optional)</span></label>
                    <textarea id="notes" name="notes" rows="3" class="input" placeholder="Allergies, preferred doctor, anything we should know">{{ old('notes') }}</textarea>
                    @error('notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">Your details are only used to manage this appointment.</p>
                    <button type="submit" class="btn-primary px-6 py-3">Confirm booking</button>
                </div>
            </form>

            <x-service-summary :service="$service" :start="$start" />
        </div>
    </div>
@endsection
