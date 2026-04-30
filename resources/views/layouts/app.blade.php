<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SkillSwap — @yield('title', 'Exchange Skills, Not Money')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/skillswap.css') }}">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        body: ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf9',
                            100: '#ccfbef',
                            200: '#99f6e0',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        },
                        ink: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>



    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 brand-gradient rounded-xl flex items-center justify-center shadow-sm">
                    <span style="font-family: Syne, sans-serif; font-weight: 800; color: white; font-size: 14px;">SS</span>
                </div>
                <span style="font-family: Syne, sans-serif; font-weight: 700; font-size: 18px;" class="brand-gradient-text">SkillSwap</span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('search') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition">Find Skills</a>
                <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition">About</a>
                @auth
                <a href="{{ route('swaps.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition">My Swaps</a>
                <a href="{{ route('sessions.index') }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg transition">Sessions</a>
                @endauth
            </div>

            {{-- Right Actions --}}
            <div class="hidden md:flex items-center gap-3">
                @auth

                {{-- Notifications --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                            class="relative w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-600 hover:bg-teal-50 transition">
                        <i class="fas fa-bell text-base"></i>
                        <span id="notif-count"
                              class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-red-500 text-white text-xs rounded-full items-center justify-center font-bold hidden"
                              style="font-family: DM Sans, sans-serif; display:none; font-size:10px; line-height:20px; text-align:center;">0</span>
                    </button>
                    <div x-show="open" x-cloak @click.away="open = false"
                         class="dropdown absolute right-0 mt-2 w-80 z-50">
                        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                            <span style="font-family: Syne, sans-serif; font-weight: 600; font-size: 15px; color: #1e293b;">Notifications</span>
                            <a href="{{ route('notifications.readAll') }}" class="text-xs font-medium text-teal-600 hover:text-teal-700">Mark all read</a>
                        </div>
                        <div id="notif-list" class="max-h-72 overflow-y-auto">
                            <p class="text-center text-sm text-slate-400 py-8">Loading...</p>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 text-center">
                            <a href="{{ route('notifications.index') }}" class="text-sm font-medium text-teal-600 hover:text-teal-700">View all notifications</a>
                        </div>
                    </div>
                </div>

                {{-- Messages --}}
                <a href="{{ route('messages.index') }}"
                   class="w-9 h-9 flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-600 hover:bg-teal-50 transition">
                    <i class="fas fa-comment-dots text-base"></i>
                </a>

                {{-- Profile --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-xl hover:bg-slate-100 transition">
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}"
                             class="w-8 h-8 rounded-lg object-cover border border-slate-200">
                        <span class="text-sm font-medium text-slate-700 max-w-24 truncate">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs text-slate-400"></i>
                    </button>
                    <div x-show="open" x-cloak @click.away="open = false"
                         class="dropdown absolute right-0 mt-2 w-56 z-50">
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="py-2">
                            @foreach([
                                ['route' => route('profile.show', Auth::id()), 'icon' => 'fa-user', 'label' => 'My Profile'],
                                ['route' => route('profile.edit'), 'icon' => 'fa-sliders', 'label' => 'Settings'],
                                ['route' => route('swaps.index'), 'icon' => 'fa-exchange-alt', 'label' => 'My Swaps'],
                                ['route' => route('messages.index'), 'icon' => 'fa-comment-dots', 'label' => 'Messages'],
                                ['route' => route('profile.saved'), 'icon' => 'fa-bookmark', 'label' => 'Saved'],
                            ] as $item)
                            <a href="{{ $item['route'] }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-teal-600 transition">
                                <i class="fas {{ $item['icon'] }} w-4 text-slate-400"></i>
                                {{ $item['label'] }}
                            </a>
                            @endforeach
                            @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">
                                <i class="fas fa-shield-alt w-4 text-red-400"></i>Admin Panel
                            </a>
                            @endif
                            <hr class="divider my-1 mx-4">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-slate-600 hover:bg-red-50 hover:text-red-600 transition">
                                    <i class="fas fa-sign-out-alt w-4 text-slate-400"></i>Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @else
                <a href="{{ route('login') }}" class="btn-ghost text-sm">Sign in</a>
                <a href="{{ route('register') }}" class="btn-primary text-sm">Get Started Free</a>
                @endauth
            </div>

            {{-- Mobile toggle --}}
            <button @click="mobileOpen = !mobileOpen" class="md:hidden w-9 h-9 flex items-center justify-center rounded-xl hover:bg-slate-100 text-slate-600 transition">
                <i class="fas" :class="mobileOpen ? 'fa-times' : 'fa-bars'"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-1">
        <a href="{{ route('search') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Find Skills</a>
        <a href="{{ route('about') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">About</a>
        @auth
        <a href="{{ route('swaps.index') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">My Swaps</a>
        <a href="{{ route('sessions.index') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Sessions</a>
        <a href="{{ route('messages.index') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Messages</a>
        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Settings</a>
        <hr class="divider my-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg">Sign out</button>
        </form>
        @else
        <hr class="divider my-2">
        <a href="{{ route('login') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-lg">Sign in</a>
        <a href="{{ route('register') }}" class="block mt-2 btn-primary justify-center text-sm">Get Started Free</a>
        @endauth
    </div>
</nav>

{{-- TOAST MESSAGES --}}
@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-cloak
     x-init="setTimeout(() => show = false, 4000)"
     class="toast fixed top-5 right-5 z-50 bg-emerald-600 text-white" style="animation: fadeIn 0.3s ease;">
    <i class="fas fa-check-circle text-emerald-200"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div x-data="{ show: true }" x-show="show" x-cloak
     x-init="setTimeout(() => show = false, 4000)"
     class="toast fixed top-5 right-5 z-50 bg-red-600 text-white">
    <i class="fas fa-times-circle text-red-200"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

@if(session('info'))
<div x-data="{ show: true }" x-show="show" x-cloak
     x-init="setTimeout(() => show = false, 4000)"
     class="toast fixed top-5 right-5 z-50 bg-sky-600 text-white">
    <i class="fas fa-info-circle text-sky-200"></i>
    <span>{{ session('info') }}</span>
</div>
@endif

@if(session('warning'))
<div x-data="{ show: true }" x-show="show" x-cloak
     x-init="setTimeout(() => show = false, 4000)"
     class="toast fixed top-5 right-5 z-50 bg-amber-500 text-white">
    <i class="fas fa-exclamation-triangle text-amber-200"></i>
    <span>{{ session('warning') }}</span>
</div>
@endif

{{-- MAIN CONTENT --}}
<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer style="background: #0f172a; color: #94a3b8;" class="mt-24">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-10 mb-12">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 brand-gradient rounded-xl flex items-center justify-center">
                        <span style="font-family: Syne, sans-serif; font-weight: 800; color: white; font-size: 14px;">SS</span>
                    </div>
                    <span style="font-family: Syne, sans-serif; font-weight: 700; font-size: 18px; color: white;">SkillSwap</span>
                </div>
                <p class="text-sm leading-relaxed mb-6" style="color: #64748b;">
                    A peer-to-peer marketplace where people exchange skills instead of money. Learn anything from anyone, for free.
                </p>
                <div class="flex items-center gap-3">
                    @foreach([['fab fa-twitter', '#'], ['fab fa-linkedin', '#'], ['fab fa-instagram', '#'], ['fab fa-github', '#']] as $social)
                    <a href="{{ $social[1] }}"
                       class="w-9 h-9 rounded-lg flex items-center justify-center transition"
                       style="background: rgba(255,255,255,0.05); color: #64748b;"
                       onmouseover="this.style.background='rgba(20,184,166,0.15)'; this.style.color='#14b8a6'"
                       onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.color='#64748b'">
                        <i class="{{ $social[0] }} text-sm"></i>
                    </a>
                    @endforeach
                </div>
            </div>
            <div>
                <p style="font-family: Syne, sans-serif; font-weight: 600; color: white; font-size: 13px; margin-bottom: 16px; letter-spacing: 0.05em; text-transform: uppercase;">Platform</p>
                <ul class="space-y-3 text-sm">
                    @foreach([['Find Skills', route('search')], ['How It Works', route('about')], ['Pricing', '#'], ['Blog', '#']] as $link)
                    <li><a href="{{ $link[1] }}" class="hover:text-teal-400 transition" style="color: #64748b;">{{ $link[0] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p style="font-family: Syne, sans-serif; font-weight: 600; color: white; font-size: 13px; margin-bottom: 16px; letter-spacing: 0.05em; text-transform: uppercase;">Support</p>
                <ul class="space-y-3 text-sm">
                    @foreach([['Contact', route('contact')], ['Help Center', '#'], ['Safety', '#'], ['Community', '#']] as $link)
                    <li><a href="{{ $link[1] }}" class="hover:text-teal-400 transition" style="color: #64748b;">{{ $link[0] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p style="font-family: Syne, sans-serif; font-weight: 600; color: white; font-size: 13px; margin-bottom: 16px; letter-spacing: 0.05em; text-transform: uppercase;">Legal</p>
                <ul class="space-y-3 text-sm">
                    @foreach([['Privacy Policy', route('privacy')], ['Terms of Service', route('terms')], ['Cookie Policy', '#']] as $link)
                    <li><a href="{{ $link[1] }}" class="hover:text-teal-400 transition" style="color: #64748b;">{{ $link[0] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4"
             style="border-top: 1px solid rgba(255,255,255,0.06);">
            <p class="text-sm" style="color: #475569;">© {{ date('Y') }} SkillSwap Inc. All rights reserved.</p>
            <p class="text-sm" style="color: #475569;">Built for learners worldwide 🌍</p>
        </div>
    </div>
</footer>

<script>
async function loadNotifications() {
    try {
        const res = await fetch('{{ route("notifications.latest") }}');
        const data = await res.json();
        const unread = data.notifications.filter(n => !n.is_read).length;
        const countEl = document.getElementById('notif-count');
        const listEl = document.getElementById('notif-list');

        if (unread > 0) {
            countEl.textContent = unread;
            countEl.style.display = 'flex';
        } else {
            countEl.style.display = 'none';
        }

        if (!data.notifications.length) {
            listEl.innerHTML = `<div class="py-10 text-center">
                <p class="text-2xl mb-2">🔔</p>
                <p class="text-sm text-slate-400">No notifications yet</p>
            </div>`;
        } else {
            listEl.innerHTML = data.notifications.map(n => `
                <div class="flex gap-3 px-5 py-3.5 hover:bg-slate-50 transition cursor-pointer ${!n.is_read ? 'bg-teal-50/50' : ''}">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg flex-shrink-0"
                         style="background: rgba(20,184,166,0.1);">${n.icon ?? '🔔'}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-800 leading-tight">${n.title}</p>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2">${n.body}</p>
                    </div>
                    ${!n.is_read ? '<div class="w-2 h-2 bg-teal-500 rounded-full mt-2 flex-shrink-0"></div>' : ''}
                </div>
            `).join('');
        }
    } catch(e) {}
}

loadNotifications();
setInterval(loadNotifications, 30000);
</script>

@stack('scripts')
</body>
</html>