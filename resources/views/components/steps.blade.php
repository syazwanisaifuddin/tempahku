@props(['current' => 1])
@php($steps = ['Service', 'Date & time', 'Your details'])
<ol class="flex items-center gap-2 text-sm">
    @foreach ($steps as $i => $label)
        @php($n = $i + 1)
        <li class="flex items-center gap-2">
            <span @class([
                'grid size-6 place-items-center rounded-full text-xs font-bold',
                'bg-brand-700 text-white' => $n <= $current,
                'bg-slate-200 text-slate-500' => $n > $current,
            ])>
                @if ($n < $current)
                    <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                @else
                    {{ $n }}
                @endif
            </span>
            <span @class(['hidden sm:inline', 'font-semibold text-slate-900' => $n === $current, 'text-slate-500' => $n !== $current])>{{ $label }}</span>
        </li>
        @if (! $loop->last)
            <li class="h-px w-6 bg-slate-300 sm:w-10" aria-hidden="true"></li>
        @endif
    @endforeach
</ol>
