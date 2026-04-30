@extends('layouts.app')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')
    
    <div class="flex-1 p-8 bg-gray-100">
        <h1 class="text-3xl font-bold mb-8">Reports & Analytics</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-500 text-sm">New Users (30d)</p>
                <p class="text-3xl font-bold">{{ $stats['new_users'] }}</p>
                <p class="text-sm text-green-600 mt-2">↑ {{ $stats['user_growth'] }}%</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-500 text-sm">Active Swaps</p>
                <p class="text-3xl font-bold">{{ $stats['active_swaps'] }}</p>
                <p class="text-sm text-blue-600 mt-2">{{ $stats['pending_swaps'] }} pending</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-500 text-sm">Completion Rate</p>
                <p class="text-3xl font-bold">{{ $stats['completion_rate'] }}%</p>
                <p class="text-sm text-gray-500 mt-2">Last 30 days</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-500 text-sm">Avg Rating</p>
                <p class="text-3xl font-bold">{{ number_format($stats['avg_rating'], 1) }}</p>
                <p class="text-sm text-yellow-600 mt-2">⭐ {{ $stats['total_reviews'] }} reviews</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Top Skills</h2>
                <div class="space-y-3">
                    @foreach($top_skills as $skill)
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3" style="background-color: {{ $skill->color }}20;">
                                <span style="color: {{ $skill->color }}">{{ $skill->icon ?? '🎯' }}</span>
                            </div>
                            <span class="font-medium">{{ $skill->name }}</span>
                        </div>
                        <span class="text-gray-500">{{ $skill->total_users }} users</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Top Users</h2>
                <div class="space-y-3">
                    @foreach($top_users as $user)
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}" class="w-8 h-8 rounded-full mr-3">
                            <div>
                                <p class="font-medium">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">⭐ {{ number_format($user->average_rating, 1) }}</p>
                            </div>
                        </div>
                        <span class="text-gray-500">{{ $user->completed_swaps }} swaps</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Recent Activity</h2>
            <div class="space-y-4">
                @foreach($recent_activity as $activity)
                <div class="flex items-start border-b pb-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm">{{ $activity->description }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
