@extends('layouts.app')
@section('title', 'My Swaps')
@section('content')

<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">My Swaps</h1>

    <div x-data="{ tab: 'received' }">
        {{-- Tabs --}}
        <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl mb-8 w-fit">
            <button @click="tab = 'received'" :class="tab === 'received' ? 'bg-white shadow text-purple-600' : 'text-gray-600'"
                    class="px-6 py-2 rounded-lg font-medium transition text-sm">
                Received ({{ $receivedRequests->total() }})
            </button>
            <button @click="tab = 'sent'" :class="tab === 'sent' ? 'bg-white shadow text-purple-600' : 'text-gray-600'"
                    class="px-6 py-2 rounded-lg font-medium transition text-sm">
                Sent ({{ $sentRequests->total() }})
            </button>
            <button @click="tab = 'active'" :class="tab === 'active' ? 'bg-white shadow text-purple-600' : 'text-gray-600'"
                    class="px-6 py-2 rounded-lg font-medium transition text-sm">
                Active ({{ $activeSwaps->count() }})
            </button>
        </div>

        {{-- Received --}}
        <div x-show="tab === 'received'">
            @forelse($receivedRequests as $swap)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $swap->requester->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-bold text-gray-800">{{ $swap->requester->name }}</p>
                            <p class="text-sm text-gray-500">{{ $swap->title }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $swap->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $swap->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $swap->status === 'accepted' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $swap->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $swap->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $swap->status === 'cancelled' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($swap->status) }}
                    </span>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('swaps.show', $swap) }}"
                       class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                        View Details
                    </a>
                    @if($swap->status === 'pending')
                    <form action="{{ route('swaps.respond', $swap) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-green-600 transition">
                            Accept
                        </button>
                    </form>
                    <form action="{{ route('swaps.respond', $swap) }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-600 transition">
                            Reject
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <div class="text-5xl mb-4">📭</div>
                <p class="text-gray-500">No swap requests received yet</p>
            </div>
            @endforelse
            {{ $receivedRequests->links() }}
        </div>

        {{-- Sent --}}
        <div x-show="tab === 'sent'" x-cloak>
            @forelse($sentRequests as $swap)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $swap->receiver->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-bold text-gray-800">{{ $swap->receiver->name }}</p>
                            <p class="text-sm text-gray-500">{{ $swap->title }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $swap->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $swap->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $swap->status === 'accepted' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $swap->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $swap->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($swap->status) }}
                    </span>
                </div>
                <div class="mt-4">
                    <a href="{{ route('swaps.show', $swap) }}"
                       class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition inline-block">
                        View Details
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <div class="text-5xl mb-4">📤</div>
                <p class="text-gray-500">No swap requests sent yet</p>
                <a href="{{ route('search') }}" class="gradient-bg text-white px-6 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition inline-block mt-4">
                    Find Teachers
                </a>
            </div>
            @endforelse
            {{ $sentRequests->links() }}
        </div>

        {{-- Active --}}
        <div x-show="tab === 'active'" x-cloak>
            @forelse($activeSwaps as $swap)
            <div class="bg-white rounded-2xl shadow-sm border border-green-100 p-6 mb-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        @php $other = $swap->requester_id === Auth::id() ? $swap->receiver : $swap->requester; @endphp
                        <img src="{{ $other->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <p class="font-bold text-gray-800">{{ $other->name }}</p>
                            <p class="text-sm text-gray-500">{{ $swap->title }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('swaps.show', $swap) }}"
                           class="gradient-bg text-white px-4 py-2 rounded-xl text-sm font-semibold hover:opacity-90 transition">
                            Manage
                        </a>
                        <a href="{{ route('sessions.create', $swap) }}"
                           class="border border-purple-600 text-purple-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-purple-50 transition">
                            Schedule
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                <div class="text-5xl mb-4">🤝</div>
                <p class="text-gray-500">No active swaps</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection