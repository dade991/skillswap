@extends('layouts.app')
@section('title', 'My Reviews')
@section('content')

<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Reviews I've Received</h1>

    @forelse($reviews as $review)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
        <div class="flex items-start space-x-4">
            <img src="{{ $review->reviewer->avatar_url }}" class="w-12 h-12 rounded-full object-cover">
            <div class="flex-1">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <p class="font-bold text-gray-800">{{ $review->reviewer->name }}</p>
                        <p class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center space-x-1">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                        @endfor
                    </div>
                </div>
                @if($review->title)
                <p class="font-medium text-gray-700 mb-1">{{ $review->title }}</p>
                @endif
                @if($review->comment)
                <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
                @endif
                <div class="flex items-center space-x-4 mt-3 text-xs text-gray-500">
                    @if($review->communication_rating)
                    <span>Communication: {{ $review->communication_rating }}⭐</span>
                    @endif
                    @if($review->knowledge_rating)
                    <span>Knowledge: {{ $review->knowledge_rating }}⭐</span>
                    @endif
                    @if($review->punctuality_rating)
                    <span>Punctuality: {{ $review->punctuality_rating }}⭐</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
        <div class="text-6xl mb-4">⭐</div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">No reviews yet</h3>
        <p class="text-gray-500">Complete swaps to receive reviews</p>
    </div>
    @endforelse

    {{ $reviews->links() }}
</div>

@endsection
