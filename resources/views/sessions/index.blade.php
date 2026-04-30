@extends('layouts.app')
@section('title', 'My Sessions')
@section('content')

<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Sessions</h1>

    <div class="mb-12">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Upcoming Sessions</h2>
        @forelse($upcomingSessions as $session)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800">{{ $session->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $session->start_time->format('M d, Y h:i A') }}</p>
                    <p class="text-sm text-gray-600 mt-1">Duration: {{ $session->duration_minutes }} minutes</p>
                </div>
                <a href="{{ route('sessions.show', $session) }}" class="gradient-bg text-white px-6 py-2 rounded-xl font-semibold hover:opacity-90 transition">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <p class="text-gray-500">No upcoming sessions</p>
        </div>
        @endforelse
    </div>

    <div>
        <h2 class="text-xl font-bold text-gray-800 mb-4">Past Sessions</h2>
        @forelse($pastSessions as $session)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-800">{{ $session->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $session->start_time->format('M d, Y h:i A') }}</p>
                </div>
                <a href="{{ route('sessions.show', $session) }}" class="text-purple-600 hover:underline font-semibold">
                    View
                </a>
            </div>
        </div>
        @empty
        <div class="text-center py-12 bg-white rounded-2xl border border-gray-100">
            <p class="text-gray-500">No past sessions</p>
        </div>
        @endforelse
        {{ $pastSessions->links() }}
    </div>
</div>

@endsection
