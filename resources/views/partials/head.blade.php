<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($title) ? $title.' · ' : '' }}{{ config('tempahku.business.name') }}</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230f766e'/%3E%3Cpath d='M9 16.5l4.5 4.5L23 11.5' stroke='white' stroke-width='3' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
{{-- Tailwind via the browser CDN build: no Node/npm build step needed. --}}
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<style type="text/tailwindcss">
    @theme {
        --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        --color-brand-50: #f0fdfa;
        --color-brand-100: #ccfbf1;
        --color-brand-200: #99f6e4;
        --color-brand-300: #5eead4;
        --color-brand-400: #2dd4bf;
        --color-brand-500: #14b8a6;
        --color-brand-600: #0d9488;
        --color-brand-700: #0f766e;
        --color-brand-800: #115e59;
        --color-brand-900: #134e4a;
    }
    @utility btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 disabled:opacity-50; }
    @utility btn-primary { @apply btn bg-brand-700 text-white shadow-sm hover:bg-brand-800; }
    @utility btn-secondary { @apply btn bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50; }
    @utility btn-danger { @apply btn bg-white text-rose-600 ring-1 ring-rose-200 hover:bg-rose-50; }
    @utility input { @apply block w-full rounded-xl border-0 bg-white px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-brand-600 focus:outline-none; }
    @utility label { @apply mb-1.5 block text-sm font-medium text-slate-700; }
    @utility card { @apply rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm; }
    @utility field-error { @apply mt-1.5 text-sm text-rose-600; }
</style>
