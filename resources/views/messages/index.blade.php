@extends('layouts.app')
@section('title', 'Messages')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Messages</h1>

    @forelse($conversations as $conversation)
    @php $other = $conversation->getOtherUser(Auth::id()); @endphp
    <a href="{{ route('messages.show', $conversation) }}"
       class="block bg-white rounded-2xl shadow-sm border {{ $conversation->hasUnreadMessages(Auth::id()) ? 'border-purple-200 bg-purple-50' : 'border-gray-100' }} p-5 mb-3 hover:shadow-md transition">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <img src="{{ $other->avatar_url }}" class="w-14 h-14 rounded-full object-cover">
                @if($other->isOnline())
                <span class="absolute bottom-0 right-0 w-4 h-4 bg-green-400 rounded-full border-2 border-white"></span>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <p class="font-bold text-gray-800">{{ $other->name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $conversation->last_message_at ? $conversation->last_message_at->diffForHumans() : '' }}
                    </p>
                </div>
                @if($conversation->lastMessage)
                <p class="text-sm text-gray-500 truncate mt-1">
                    {{ $conversation->lastMessage->is_deleted ? 'Message deleted' : $conversation->lastMessage->content }}
                </p>
                @endif
            </div>
            @if($conversation->hasUnreadMessages(Auth::id()))
            <span class="w-3 h-3 bg-purple-600 rounded-full flex-shrink-0"></span>
            @endif
        </div>
    </a>
    @empty
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
        <div class="text-6xl mb-4">💬</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No messages yet</h3>
        <p class="text-gray-500 mb-6">Accept a swap request to start chatting</p>
        <a href="{{ route('search') }}" class="gradient-bg text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition inline-block">
            Find People
        </a>
    </div>
    @endforelse

    {{ $conversations->links() }}
</div>

@endsection