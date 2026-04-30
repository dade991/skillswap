@extends('layouts.app')
@section('title', 'Exchange Skills, Not Money')
@section('content')

{{-- HERO --}}
<section class="hero-bg text-white py-28">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <div class="inline-flex items-center gap-2 mb-6 px-4 py-2 rounded-full text-sm font-medium"
             style="background: rgba(20,184,166,0.15); border: 1px solid rgba(20,184,166,0.3); color: #5eead4;">
            <span class="w-2 h-2 bg-teal-400 rounded-full animate-pulse"></span>
            {{ number_format($totalUsers) }}+ people already swapping skills
        </div>
        <h1 style="font-family: Syne, sans-serif; font-weight: 800; font-size: clamp(2.5rem, 6vw, 4.5rem); line-height: 1.05; color: white;" class="mb-6">
            Learn Anything.<br>
            <span style="background: linear-gradient(135deg, #5eead4, #67e8f9); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Teach What You Know.</span>
        </h1>
        <p class="text-lg mb-10 max-w-2xl mx-auto" style="color: #94a3b8; line-height: 1.7;">
            SkillSwap is a peer-to-peer marketplace where you exchange skills instead of money. No courses, no fees — just people helping people grow.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
            <a href="{{ route('register') }}"
               class="btn-primary text-base px-8 py-3.5 shadow-lg"
               style="box-shadow: 0 8px 32px rgba(13,148,136,0.4);">
                Start Swapping Free <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ route('search') }}"
               class="flex items-center gap-2 text-sm font-medium px-6 py-3.5 rounded-xl transition"
               style="color: #94a3b8; border: 1.5px solid rgba(255,255,255,0.12);"
               onmouseover="this.style.borderColor='rgba(255,255,255,0.3)'; this.style.color='white'"
               onmouseout="this.style.borderColor='rgba(255,255,255,0.12)'; this.style.color='#94a3b8'">
                <i class="fas fa-search text-xs"></i> Browse Skills
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto">
            @foreach([
                [$totalUsers, 'Members'],
                [$totalSwaps, 'Swaps Done'],
                [$totalSkills, 'Skills'],
            ] as $stat)
            <div class="stat-card">
                <p style="font-family: Syne, sans-serif; font-weight: 700; font-size: 1.75rem; color: white;">{{ number_format($stat[0]) }}+</p>
                <p class="text-xs mt-1" style="color: #64748b;">{{ $stat[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SEARCH --}}
<div class="max-w-3xl mx-auto px-4 -mt-6 relative z-10 mb-16">
    <form action="{{ route('search') }}" method="GET"
          class="bg-white rounded-2xl p-2 flex flex-col sm:flex-row gap-2"
          style="box-shadow: 0 20px 60px rgba(15,23,42,0.12); border: 1px solid #e2e8f0;">
        <input type="text" name="skill" placeholder="What skill do you want to learn?"
               class="input flex-1" style="border: none; background: #f8fafc;"
               value="{{ request('skill') }}">
        <input type="text" name="location" placeholder="Location"
               class="input w-40" style="border: none; background: #f8fafc;"
               value="{{ request('location') }}">
        <button type="submit" class="btn-primary px-6">
            <i class="fas fa-search"></i> Search
        </button>
    </form>
</div>

{{-- CATEGORIES --}}
@if($featuredCategories->count())
<section class="max-w-7xl mx-auto px-4 mb-24">
    <div class="text-center mb-12">
        <p class="section-label mb-3">Browse by Category</p>
        <h2 style="font-family: Syne, sans-serif; font-weight: 700; font-size: 2rem; color: #0f172a;">Find Your Perfect Match</h2>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($featuredCategories as $cat)
        <a href="{{ route('search', ['category' => $cat->slug]) }}"
           class="card p-6 text-center group">
            <div class="text-3xl mb-3">{{ $cat->icon ?? '📚' }}</div>
            <p style="font-family: Syne, sans-serif; font-weight: 600; color: #1e293b; font-size: 15px;" class="group-hover:text-teal-600 transition">{{ $cat->name }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $cat->total_skills }} skills</p>
        </a>
        @endforeach
    </div>
</section>
@endif

{{-- TOP TEACHERS --}}
<section class="py-24" style="background: #f1f5f9;">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="section-label mb-3">Community</p>
                <h2 style="font-family: Syne, sans-serif; font-weight: 700; font-size: 2rem; color: #0f172a;">Top Skill Teachers</h2>
            </div>
            <a href="{{ route('search') }}" class="btn-secondary text-sm">View All</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredUsers as $user)
            <div class="card overflow-hidden">
                <div class="h-16 brand-gradient relative">
                    <div class="absolute -bottom-6 left-5">
                        <div class="relative">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                                 class="w-12 h-12 rounded-xl object-cover border-2 border-white">
                            @if($user->isOnline())
                            <span class="online-dot" style="position: absolute; bottom: 0; right: 0; width: 10px; height: 10px; background: #22c55e; border-radius: 50%; border: 2px solid white;"></span>
                            @endif
                        </div>
                    </div>
                    @if($user->is_verified)
                    <div class="absolute top-3 right-3 w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                    @endif
                </div>
                <div class="pt-9 pb-5 px-5">
                    <p style="font-family: Syne, sans-serif; font-weight: 600; color: #1e293b; font-size: 15px;">{{ $user->name }}</p>
                    <p class="text-xs text-slate-400 mb-2">{{ $user->profession ?? 'Skill Teacher' }}</p>
                    <div class="flex items-center gap-1 mb-3">
                        <i class="fas fa-star text-amber-400 text-xs"></i>
                        <span class="text-sm font-semibold text-slate-700">{{ number_format($user->average_rating, 1) }}</span>
                        <span class="text-xs text-slate-400">· {{ $user->completed_swaps }} swaps</span>
                    </div>
                    <div class="flex flex-wrap gap-1 mb-4">
                        @foreach($user->skillsOffered->take(2) as $skill)
                        <span class="skill-pill">{{ $skill->name }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('profile.show', $user->id) }}"
                       class="btn-primary text-xs w-full justify-center py-2.5">View Profile</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="max-w-7xl mx-auto px-4 py-24">
    <div class="text-center mb-16">
        <p class="section-label mb-3">Simple Process</p>
        <h2 style="font-family: Syne, sans-serif; font-weight: 700; font-size: 2rem; color: #0f172a;">How SkillSwap Works</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        @foreach([
            ['01', '👤', 'Create Your Profile', 'Sign up, list skills you can teach and skills you want to learn.'],
            ['02', '🔍', 'Find Your Match', 'Search for people who have what you need and want what you offer.'],
            ['03', '🤝', 'Send a Request', 'Propose a swap, schedule a session and start learning together.'],
            ['04', '⭐', 'Rate & Grow', 'Leave reviews, build your reputation and unlock more connections.'],
        ] as $step)
        <div class="text-center">
            <div class="flex items-center justify-center mb-5">
                <div class="feature-icon text-2xl">{{ $step[1] }}</div>
            </div>
            <div class="flex items-center justify-center gap-2 mb-3">
                <span class="text-xs font-bold text-teal-600 tracking-widest">{{ $step[0] }}</span>
                <div class="h-px bg-teal-200 flex-1 max-w-8"></div>
            </div>
            <h3 style="font-family: Syne, sans-serif; font-weight: 600; color: #1e293b; font-size: 16px;" class="mb-2">{{ $step[2] }}</h3>
            <p class="text-sm text-slate-500 leading-relaxed">{{ $step[3] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="hero-bg py-24 text-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 style="font-family: Syne, sans-serif; font-weight: 800; font-size: clamp(1.75rem, 4vw, 2.75rem); color: white;" class="mb-4">
            Ready to Start Learning?
        </h2>
        <p class="text-lg mb-10" style="color: #94a3b8;">Join {{ number_format($totalUsers) }}+ people already exchanging skills on SkillSwap — completely free.</p>
        <a href="{{ route('register') }}"
           class="btn-primary text-base px-10 py-4"
           style="box-shadow: 0 8px 32px rgba(13,148,136,0.4);">
            Join SkillSwap Free <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

@endsection
