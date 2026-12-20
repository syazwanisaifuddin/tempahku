<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    @include('partials.head')
</head>
<body class="h-full bg-slate-50 font-sans text-slate-700 antialiased">
    @php($nav = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['Bookings', 'admin.bookings.index', 'admin.bookings.*', 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5'],
        ['Services', 'admin.services.index', 'admin.services.*', 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z'],
        ['Availability', 'admin.availability.edit', 'admin.availability.*', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
    ])

    <div class="lg:grid lg:min-h-full lg:grid-cols-[16rem_1fr]">
        {{-- Sidebar (desktop) / top bar (mobile) --}}
        <aside class="border-b border-slate-800 bg-slate-900 text-slate-300 lg:border-b-0">
            <div class="flex h-16 items-center justify-between px-5 lg:h-auto lg:flex-col lg:items-stretch lg:px-4 lg:py-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 lg:px-2">
                    <span class="grid size-9 place-items-center rounded-xl bg-brand-600 text-white">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-bold text-white">TempahKu</span>
                        <span class="block text-xs text-slate-400">{{ config('tempahku.business.name') }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">@csrf<button class="text-sm text-slate-400 hover:text-white">Log out</button></form>
            </div>

            <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-col lg:px-4 lg:pb-0">
                @foreach ($nav as [$label, $route, $pattern, $icon])
                    <a href="{{ route($route) }}" @class([
                        'flex shrink-0 items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition',
                        'bg-slate-800 text-white' => request()->routeIs($pattern),
                        'hover:bg-slate-800/60 hover:text-white' => ! request()->routeIs($pattern),
                    ])>
                        <svg class="size-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-8 hidden border-t border-slate-800 px-6 py-5 text-sm lg:block">
                <p class="font-medium text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                <div class="mt-4 flex items-center gap-4">
                    <a href="{{ route('home') }}" target="_blank" class="text-slate-400 hover:text-white">View site ↗</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-slate-400 hover:text-white">Log out</button></form>
                </div>
            </div>
        </aside>

        <main class="min-w-0 px-4 py-8 sm:px-8 lg:py-10">
            <div class="mx-auto max-w-6xl">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $title ?? '' }}</h1>
                        @hasSection('subtitle')<p class="mt-1 text-sm text-slate-500">@yield('subtitle')</p>@endif
                    </div>
                    @yield('actions')
                </div>
                <x-flash />
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
