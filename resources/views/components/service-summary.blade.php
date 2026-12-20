@props(['service', 'start' => null])
<aside class="card p-6 lg:sticky lg:top-24">
    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Your appointment</p>
    <h2 class="mt-2 text-lg font-semibold text-slate-900">{{ $service->name }}</h2>
    @if ($service->description)
        <p class="mt-1 text-sm text-slate-600">{{ $service->description }}</p>
    @endif
    <dl class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-sm">
        <div class="flex justify-between"><dt class="text-slate-500">Duration</dt><dd class="font-medium text-slate-900">{{ $service->formattedDuration() }}</dd></div>
        @if ($start)
            <div class="flex justify-between"><dt class="text-slate-500">Date</dt><dd class="font-medium text-slate-900">{{ $start->format('D, j M Y') }}</dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Time</dt><dd class="font-medium text-slate-900">{{ $start->format('g:i A') }} – {{ $start->addMinutes($service->duration_minutes)->format('g:i A') }}</dd></div>
        @endif
        <div class="flex justify-between border-t border-slate-100 pt-3"><dt class="font-medium text-slate-900">Total</dt><dd class="text-lg font-bold text-slate-900">{{ $service->formattedPrice() }}</dd></div>
    </dl>
    <p class="mt-4 text-xs text-slate-500">Pay at the counter on the day. Cancel online up to {{ config('tempahku.booking.cancel_cutoff_hours') }} hours before.</p>
</aside>
