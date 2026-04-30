@extends('layouts.app')
@section('title', 'Saved Profiles')
@section('content')

<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Saved Profiles</h1>

    @forelse($saved as $savedProfile)
    @php $user = $savedProfile->savedUser; @endphp
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4 card-hover">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ $user->avatar_url }}" class="w-16 h-16 rounded-full object-cover">
                <div>
                    <h3 class="font-bold text-gray-800">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $user->profession }}</p>
                    <div class="flex items-center space-x-1 mt-1">
                        <i class="fas fa-star text-yellow-400 text-xs"></i>
                        <span class="text-sm font-medium">{{ number_format($user->average_rating, 1) }}</span>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('profile.show', $user->id) }}" class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                    View Profile
                </a>
                <a href="{{ route('swaps.create', $user->id) }}" class="border border-purple-600 text-purple-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-50 transition">
                    Request Swap
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
        <div class="text-6xl mb-4">🔖</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No saved profiles yet</h3>
        <p class="text-gray-500 mb-6">Save profiles to easily find them later</p>
        <a href="{{ route('search') }}" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition inline-block">
            Find Teachers
        </a>
    </div>
    @endforelse

    {{ $saved->links() }}
</div>

@endsection
