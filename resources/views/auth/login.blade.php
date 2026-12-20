<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    @include('partials.head', ['title' => 'Staff login'])
</head>
<body class="grid min-h-full place-items-center bg-slate-50 px-4 font-sans antialiased">
    <div class="w-full max-w-sm py-12">
        <a href="{{ route('home') }}" class="flex justify-center"><x-logo><span class="block text-xs text-slate-500">Staff area</span></x-logo></a>

        <form method="POST" action="{{ route('login') }}" class="card mt-8 space-y-5 p-6 sm:p-8">
            @csrf
            <div>
                <h1 class="text-xl font-bold text-slate-900">Sign in</h1>
                <p class="mt-1 text-sm text-slate-500">Manage bookings, services and opening hours.</p>
            </div>
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input" required autofocus autocomplete="username">
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" class="input" required autocomplete="current-password">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-300 accent-brand-700"> Remember me
            </label>
            <button type="submit" class="btn-primary w-full py-3">Sign in</button>
        </form>

        @if (app()->environment('local'))
            <p class="mt-4 text-center text-xs text-slate-500">Demo: <span class="font-mono">admin@example.com</span> / <span class="font-mono">password</span></p>
        @endif
    </div>
</body>
</html>
