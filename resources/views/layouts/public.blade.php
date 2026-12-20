<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    @include('partials.head')
</head>
<body class="flex min-h-full flex-col bg-slate-50 font-sans text-slate-700 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
            <a href="{{ route('home') }}" aria-label="Home"><x-logo /></a>
            <nav class="flex items-center gap-1 whitespace-nowrap text-sm font-medium sm:gap-2">
                <a href="{{ route('home') }}#services" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:text-slate-900 sm:block">Services</a>
                <a href="{{ route('home') }}#hours" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:text-slate-900 sm:block">Hours</a>
                <a href="{{ route('lookup.create') }}" class="hidden rounded-lg px-3 py-2 text-slate-600 hover:text-slate-900 sm:block">My booking</a>
                <a href="{{ route('home') }}#services" class="ml-1 inline-flex items-center rounded-xl bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">Book now</a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p>&copy; {{ now()->year }} {{ config('tempahku.business.name') }} · {{ config('tempahku.business.address') }}</p>
            <p><a href="{{ route('lookup.create') }}" class="hover:text-slate-700">Find my booking</a> · <a href="{{ route('login') }}" class="hover:text-slate-700">Staff login</a> · Powered by <span class="font-semibold text-slate-700">TempahKu</span></p>
        </div>
    </footer>
</body>
</html>
