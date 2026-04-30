@extends('layouts.app')
@section('title', 'Swap Details')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ $swapRequest->title }}</h1>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                {{ $swapRequest->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $swapRequest->status === 'accepted' ? 'bg-green-100 text-green-800' : '' }}
                {{ $swapRequest->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $swapRequest->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                {{ $swapRequest->status === 'cancelled' ? 'bg-gray-100 text-gray-800' : '' }}">
                {{ ucfirst($swapRequest->status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="flex items-center space-x-4">
                <img src="{{ $swapRequest->requester->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <p class="text-sm text-gray-500">Requester</p>
                    <p class="font-bold text-gray-800">{{ $swapRequest->requester->name }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <img src="{{ $swapRequest->receiver->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <p class="text-sm text-gray-500">Receiver</p>
                    <p class="font-bold text-gray-800">{{ $swapRequest->receiver->name }}</p>
                </div>
            </div>
        </div>

        @if($swapRequest->message)
        <div class="bg-gray-50 rounded-xl p-4 mb-6">
            <p class="text-gray-600">{{ $swapRequest->message }}</p>
        </div>
        @endif

        <div class="flex gap-4">
            @if($swapRequest->status === 'pending' && Auth::id() === $swapRequest->receiver_id)
            <form action="{{ route('swaps.respond', $swapRequest) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="accepted">
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-xl font-semibold hover:bg-green-600 transition">
                    Accept Swap
                </button>
            </form>
            <form action="{{ route('swaps.respond', $swapRequest) }}" method="POST" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-xl font-semibold hover:bg-red-600 transition">
                    Reject
                </button>
            </form>
            @endif

            @if($swapRequest->status === 'accepted')
            <a href="{{ route('sessions.create', $swapRequest) }}" class="flex-1 text-center gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                Schedule Session
            </a>
            @endif
        </div>
    </div>
</div>

@endsection
