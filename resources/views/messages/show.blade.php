@extends('layouts.app')
@section('title', 'Chat with ' . $otherUser->name)
@section('content')

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden" style="height: 80vh; display: flex; flex-direction: column;">

        {{-- Header --}}
        <div class="flex items-center space-x-4 p-5 border-b border-gray-100 bg-white">
            <a href="{{ route('messages.index') }}" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div class="relative">
                <img src="{{ $otherUser->avatar_url }}" class="w-10 h-10 rounded-full object-cover">
                @if($otherUser->isOnline())
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                @endif
            </div>
            <div>
                <p class="font-bold text-gray-800">{{ $otherUser->name }}</p>
                <p class="text-xs text-gray-500">{{ $otherUser->isOnline() ? 'Online' : 'Offline' }}</p>
            </div>
            <div class="ml-auto flex space-x-2">
                <a href="{{ route('profile.show', $otherUser->id) }}"
                   class="text-sm text-purple-600 hover:text-purple-800 font-medium">View Profile</a>
            </div>
        </div>

        {{-- Messages --}}
        <div class="flex-1 overflow-y-auto p-6 space-y-4" id="messages-container">
            @foreach($messages as $message)
            @if(!$message->is_deleted)
            <div class="flex {{ $message->user_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                @if($message->user_id !== Auth::id())
                <img src="{{ $message->sender->avatar_url }}" class="w-8 h-8 rounded-full object-cover mr-3 self-end">
                @endif
                <div class="max-w-xs lg:max-w-md">
                    @if($message->reply_to_id && $message->replyTo)
                    <div class="text-xs text-gray-500 mb-1 px-3 py-2 bg-gray-100 rounded-xl border-l-4 border-purple-400">
                        <p class="font-semibold">{{ $message->replyTo->sender->name }}</p>
                        <p class="truncate">{{ $message->replyTo->content }}</p>
                    </div>
                    @endif
                    <div class="{{ $message->user_id === Auth::id() ? 'gradient-bg text-white' : 'bg-gray-100 text-gray-800' }} px-4 py-3 rounded-2xl text-sm">
                        @if($message->type === 'image')
                        <img src="{{ asset('storage/' . $message->file_url) }}" class="rounded-lg max-w-full">
                        @elseif($message->type === 'file')
                        <a href="{{ asset('storage/' . $message->file_url) }}" target="_blank"
                           class="flex items-center space-x-2 hover:opacity-80">
                            <i class="fas fa-file text-2xl"></i>
                            <span class="underline">{{ $message->file_name }}</span>
                        </a>
                        @else
                        {{ $message->content }}
                        @endif
                    </div>
                    <div class="flex items-center space-x-2 mt-1 {{ $message->user_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                        <p class="text-xs text-gray-400">{{ $message->created_at->format('h:i A') }}</p>
                        @if($message->is_edited)
                        <p class="text-xs text-gray-400">edited</p>
                        @endif
                        @if($message->user_id === Auth::id() && $message->is_read)
                        <i class="fas fa-check-double text-xs text-blue-500"></i>
                        @endif
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        {{-- Input --}}
        <div class="border-t border-gray-100 p-4">
            <form action="{{ route('messages.store', $conversation) }}" method="POST"
                  enctype="multipart/form-data" class="flex items-center space-x-3">
                @csrf
                <label class="text-gray-400 hover:text-purple-600 cursor-pointer">
                    <i class="fas fa-paperclip text-xl"></i>
                    <input type="file" name="file" class="hidden" onchange="this.form.submit()">
                </label>
                <input type="text" name="content" placeholder="Type a message..."
                       class="flex-1 px-4 py-3 bg-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                       id="message-input">
                <button type="submit"
                        class="gradient-bg text-white w-10 h-10 rounded-xl flex items-center justify-center hover:opacity-90 transition">
                    <i class="fas fa-paper-plane text-sm"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto scroll to bottom
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;

    // Send on Enter
    document.getElementById('message-input').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            this.closest('form').submit();
        }
    });
</script>
@endpush

@endsection