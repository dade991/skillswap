@extends('layouts.app')
@section('title', 'Leave a Review')
@section('content')

<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Leave a Review</h1>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center space-x-4 mb-8 pb-6 border-b">
            <img src="{{ $reviewee->avatar_url }}" class="w-16 h-16 rounded-full object-cover">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $reviewee->name }}</h2>
                <p class="text-gray-500">{{ $swapRequest->title }}</p>
            </div>
        </div>

        <form action="{{ route('reviews.store', $swapRequest) }}" method="POST">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Overall Rating *</label>
                    <div class="flex space-x-2">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" required class="hidden peer">
                            <i class="fas fa-star text-3xl text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400"></i>
                        </label>
                        @endfor
                    </div>
                    @error('rating')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Review Title</label>
                    <input type="text" name="title" placeholder="Great teacher!"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Your Review</label>
                    <textarea name="comment" rows="5" placeholder="Share your experience..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400"></textarea>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Communication</label>
                        <select name="communication_rating"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                            <option value="">Rate</option>
                            @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Knowledge</label>
                        <select name="knowledge_rating"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                            <option value="">Rate</option>
                            @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Punctuality</label>
                        <select name="punctuality_rating"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-400">
                            <option value="">Rate</option>
                            @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                        Submit Review
                    </button>
                    <a href="{{ route('swaps.show', $swapRequest) }}" class="flex-1 text-center border border-gray-200 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
