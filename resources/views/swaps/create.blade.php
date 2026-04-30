@extends('layouts.app')
@section('title', 'Request Swap')
@section('content')

<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Request Skill Swap</h1>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center space-x-4 mb-8 pb-6 border-b">
            <img src="{{ $receiver->avatar_url }}" class="w-16 h-16 rounded-full object-cover">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $receiver->name }}</h2>
                <p class="text-gray-500">{{ $receiver->profession }}</p>
            </div>
        </div>

        <form action="{{ route('swaps.store') }}" method="POST">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Swap Title *</label>
                    <input type="text" name="title" required
                           placeholder="e.g., Python for Web Design"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Your Skill to Offer *</label>
                    <select name="requester_skill_id" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        <option value="">Select a skill you can teach</option>
                        @foreach($currentUser->skillsOffered as $skill)
                        <option value="{{ $skill->pivot->id }}">{{ $skill->name }} ({{ $skill->pivot->level }})</option>
                        @endforeach
                    </select>
                    @error('requester_skill_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Skill You Want to Learn *</label>
                    <select name="receiver_skill_id" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        <option value="">Select a skill they can teach</option>
                        @foreach($receiver->skillsOffered as $skill)
                        <option value="{{ $skill->pivot->id }}">{{ $skill->name }} ({{ $skill->pivot->level }})</option>
                        @endforeach
                    </select>
                    @error('receiver_skill_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                    <textarea name="message" rows="4"
                              placeholder="Introduce yourself and explain what you'd like to learn..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400"></textarea>
                    @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Swap Type *</label>
                    <select name="type" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                        <option value="swap">Free Skill Swap</option>
                        <option value="paid">Paid Session</option>
                    </select>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                        Send Request
                    </button>
                    <a href="{{ route('profile.show', $receiver->id) }}" class="flex-1 text-center border border-gray-200 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
