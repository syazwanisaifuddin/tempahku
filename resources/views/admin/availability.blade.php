@extends('layouts.admin', ['title' => 'Availability'])

@section('subtitle', 'Weekly opening hours, breaks and holidays. Customers only see slots inside these hours.')

@section('content')
    @php($hm = fn ($t) => \App\Models\BusinessHour::hm($t))
    <div class="grid gap-6 2xl:grid-cols-[1fr_22rem]">
        <form method="POST" action="{{ route('admin.availability.hours') }}" class="card">
            @csrf @method('PUT')
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Weekly hours</h2>
            </div>

            <div class="divide-y divide-slate-100">
                <div class="hidden grid-cols-[8rem_1fr_1fr] gap-4 px-6 py-2 text-xs font-semibold uppercase tracking-wider text-slate-500 md:grid">
                    <span>Day</span><span>Open – close</span><span>Break (optional)</span>
                </div>
                @foreach ($days as $day)
                    @php($d = $day->day_of_week)
                    <div class="grid gap-3 px-6 py-4 md:grid-cols-[8rem_1fr_1fr] md:items-center md:gap-4">
                        <label class="flex items-center gap-2.5 font-medium text-slate-900">
                            <input type="hidden" name="days[{{ $d }}][is_open]" value="0">
                            <input type="checkbox" name="days[{{ $d }}][is_open]" value="1" class="size-4 accent-brand-700" @checked(old("days.$d.is_open", $day->is_open))>
                            {{ $day->dayName() }}
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="time" name="days[{{ $d }}][opens_at]" value="{{ old("days.$d.opens_at", $hm($day->opens_at)) }}" class="input" aria-label="{{ $day->dayName() }} opens">
                            <span class="text-slate-400">–</span>
                            <input type="time" name="days[{{ $d }}][closes_at]" value="{{ old("days.$d.closes_at", $hm($day->closes_at)) }}" class="input" aria-label="{{ $day->dayName() }} closes">
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="time" name="days[{{ $d }}][break_starts_at]" value="{{ old("days.$d.break_starts_at", $hm($day->break_starts_at)) }}" class="input" aria-label="{{ $day->dayName() }} break starts">
                            <span class="text-slate-400">–</span>
                            <input type="time" name="days[{{ $d }}][break_ends_at]" value="{{ old("days.$d.break_ends_at", $hm($day->break_ends_at)) }}" class="input" aria-label="{{ $day->dayName() }} break ends">
                        </div>
                        @foreach (['opens_at', 'closes_at', 'break_starts_at', 'break_ends_at'] as $f)
                            @error("days.$d.$f")<p class="field-error md:col-span-3">{{ $message }}</p>@enderror
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end border-t border-slate-100 px-6 py-4">
                <button class="btn-primary">Save hours</button>
            </div>
        </form>

        <section class="card h-fit">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-semibold text-slate-900">Blocked dates</h2>
                <p class="mt-1 text-sm text-slate-500">Public holidays, leave or renovation days.</p>
            </div>

            <form method="POST" action="{{ route('admin.blocked-dates.store') }}" class="space-y-3 border-b border-slate-100 px-6 py-5">
                @csrf
                <input type="date" name="date" value="{{ old('date') }}" min="{{ today()->toDateString() }}" class="input" required aria-label="Date">
                @error('date')<p class="field-error">{{ $message }}</p>@enderror
                <input name="reason" value="{{ old('reason') }}" class="input" placeholder="Reason, e.g. Hari Raya Aidilfitri" aria-label="Reason">
                <button class="btn-primary w-full">Block date</button>
            </form>

            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($blockedDates as $blocked)
                    <li class="flex items-center justify-between gap-3 px-6 py-3">
                        <div>
                            <p class="font-medium text-slate-900">{{ $blocked->date->format('D, j M Y') }}</p>
                            <p class="text-xs text-slate-500">{{ $blocked->reason ?: 'Closed' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.blocked-dates.destroy', $blocked) }}">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold text-rose-600 hover:underline">Remove</button>
                        </form>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-slate-500">No upcoming blocked dates.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
