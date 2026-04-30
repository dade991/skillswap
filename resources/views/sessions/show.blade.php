@extends('layouts.app')
@section('title', 'Session Details')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ $session->title }}</h1>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                {{ $session->status === 'scheduled' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $session->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                {{ $session->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                {{ ucfirst($session->status) }}
            </span>
        </div>

        <div class="space-y-4 mb-8">
            <div class="flex items-center space-x-3">
                <i class="fas fa-calendar text-purple-500"></i>
                <span class="text-gray-700">{{ $session->start_time->format('l, F d, Y') }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <i class="fas fa-clock text-purple-500"></i>
                <span class="text-gray-700">{{ $session->start_time->format('h:i A') }} ({{ $session->duration_minutes }} minutes)</span>
            </div>
            <div class="flex items-center space-x-3">
                <i class="fas fa-video text-purple-500"></i>
                <span class="text-gray-700">{{ ucfirst(str_replace('_', ' ', $session->platform)) }}</span>
            </div>
            @if($session->meeting_link)
            <div class="flex items-center space-x-3">
                <i class="fas fa-link text-purple-500"></i>
                <a href="{{ $session->meeting_link }}" target="_blank" class="text-purple-600 hover:underline">Join Meeting</a>
            </div>
            @endif
        </div>

        @if($session->description)
        <div class="bg-gray-50 rounded-xl p-4 mb-6">
            <p class="text-gray-600">{{ $session->description }}</p>
        </div>
        @endif

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="flex items-center space-x-4">
                <img src="{{ $session->teacher->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <p class="text-sm text-gray-500">Teacher</p>
                    <p class="font-bold text-gray-800">{{ $session->teacher->name }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <img src="{{ $session->student->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <p class="text-sm text-gray-500">Student</p>
                    <p class="font-bold text-gray-800">{{ $session->student->name }}</p>
                </div>
            </div>
        </div>

        @if($session->status === 'scheduled')
        <div class="flex gap-4">
            <form action="{{ route('sessions.complete', $session) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-xl font-semibold hover:bg-green-600 transition">
                    Mark as Complete
                </button>
            </form>
            <form action="{{ route('sessions.cancel', $session) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl font-semibold hover:bg-red-600 transition">
                    Cancel Session
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

@endsection
