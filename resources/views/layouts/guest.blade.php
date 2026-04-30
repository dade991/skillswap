<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- TailwindCSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- AlpineJS -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <!-- Custom CSS -->
        <link rel="stylesheet" href="{{ asset('css/skillswap.css') }}">
    </head>
    <body class="auth-shell font-sans text-slate-900 antialiased">
        <div class="relative min-h-screen flex flex-col items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-3 rounded-full border border-white/60 bg-white/70 px-5 py-3 shadow-lg shadow-slate-200/60 backdrop-blur-xl transition hover:-translate-y-0.5 hover:shadow-xl">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-600 via-cyan-500 to-blue-600 text-lg font-extrabold text-white shadow-lg shadow-cyan-500/25">SS</span>
                    <span class="text-left">
                        <span class="block text-lg font-extrabold tracking-tight text-slate-900">SkillSwap</span>
                        <span class="block text-xs font-medium uppercase tracking-[0.25em] text-slate-500">Exchange skills, not money</span>
                    </span>
                </a>
            </div>

            <div class="auth-card w-full sm:max-w-md rounded-[2rem] px-6 py-8 sm:px-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
