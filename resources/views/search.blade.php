@extends('layouts.app')
@section('title', 'Find Skills')
@section('content')

<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Find Skill Teachers</h1>

    {{-- Filters --}}
    <form action="{{ route('search') }}" method="GET"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="skill" placeholder="Skill (e.g. Python, Design)"
                   value="{{ request('skill') }}"
                   class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
            <input type="text" name="location" placeholder="Location"
                   value="{{ request('location') }}"
                   class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
            <select name="level" class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                <option value="">All Levels</option>
                <option value="beginner" {{ request('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                <option value="intermediate" {{ request('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                <option value="expert" {{ request('level') == 'expert' ? 'selected' : '' }}>Expert</option>
            </select>
            <select name="sort" class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                <option value="swaps" {{ request('sort') == 'swaps' ? 'selected' : '' }}>Most Swaps</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
            </select>
        </div>
        <div class="flex gap-3 mt-4">
            <button type="submit" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            <a href="{{ route('search') }}" class="px-8 py-3 border border-gray-200 rounded-xl text-gray-600 hover:bg-gray-50 transition">
                Clear
            </a>
        </div>
    </form>

    {{-- Results --}}
    <div class="flex justify-between items-center mb-6">
        <p class="text-gray-600">{{ $users->total() }} teachers found</p>
    </div>

    @if($users->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($users as $user)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden card-hover">
            <div class="gradient-bg h-20 relative">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="w-16 h-16 rounded-full border-4 border-white absolute -bottom-8 left-6 object-cover">
                @if($user->isOnline())
                <span class="absolute bottom-0 left-16 w-4 h-4 bg-green-400 rounded-full border-2 border-white"></span>
                @endif
            </div>
            <div class="pt-12 pb-6 px-6">
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <div class="flex items-center space-x-1">
                            <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                            @if($user->is_verified)
                            <i class="fas fa-check-circle text-blue-500 text-sm"></i>
                            @endif
                        </div>
                        <p class="text-sm text-gray-500">{{ $user->profession ?? 'Skill Teacher' }}</p>
                        @if($user->location)
                        <p class="text-xs text-gray-400 mt-1"><i class="fas fa-map-marker-alt mr-1"></i>{{ $user->location }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="font-bold text-gray-800">{{ number_format($user->average_rating, 1) }}</span>
                        </div>
                        <p class="text-xs text-gray-500">{{ $user->completed_swaps }} swaps</p>
                    </div>
                </div>
                @if($user->bio)
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $user->bio }}</p>
                @endif
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Offers</p>
                    <div class="flex flex-wrap gap-1">
                        @foreach($user->skillsOffered->take(3) as $skill)
                        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-medium">
                            {{ $skill->name }}
                        </span>
                        @endforeach
                        @if($user->skillsOffered->count() > 3)
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs">
                            +{{ $user->skillsOffered->count() - 3 }} more
                        </span>
                        @endif
                    </div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('profile.show', $user->id) }}"
                       class="flex-1 text-center gradient-bg text-white py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                        View Profile
                    </a>
                    @auth
                    @if(Auth::id() !== $user->id)
                    <a href="{{ route('swaps.create', $user->id) }}"
                       class="px-4 py-2 border-2 border-purple-600 text-purple-600 rounded-xl text-sm font-semibold hover:bg-purple-50 transition">
                        Swap
                    </a>
                    @endif
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $users->links() }}</div>
    @else
    <div class="text-center py-20">
        <div class="text-6xl mb-4">🔍</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No teachers found</h3>
        <p class="text-gray-500 mb-6">Try different keywords or browse all skills</p>
        <a href="{{ route('search') }}" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition inline-block">
            Browse All
        </a>
    </div>
    @endif
</div>

@endsection