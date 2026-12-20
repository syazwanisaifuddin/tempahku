<span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
    <span class="grid size-9 place-items-center rounded-xl bg-brand-700 text-white shadow-sm">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
    </span>
    <span class="leading-tight">
        <span class="block whitespace-nowrap text-[15px] font-bold tracking-tight text-slate-900">{{ config('tempahku.business.name') }}</span>
        {{ $slot }}
    </span>
</span>
