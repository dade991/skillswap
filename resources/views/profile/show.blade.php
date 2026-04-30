@extends('layouts.app')
@section('title', $user->name)
@section('content')

<div class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Left Column --}}
        <div class="lg:col-span-1 space-y-6">
            {{-- Profile Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="gradient-bg h-24"></div>
                <div class="px-6 pb-6">
                    <div class="relative -mt-12 mb-4">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                             class="w-24 h-24 rounded-2xl border-4 border-white shadow-md object-cover">
                        @if($user->isOnline())
                        <span class="absolute bottom-1 right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-white"></span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-2 mb-1">
                        <h1 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h1>
                        @if($user->is_verified)
                        <i class="fas fa-check-circle text-blue-500"></i>
                        @endif
                    </div>
                    <p class="text-gray-500 mb-2">{{ $user->profession ?? 'SkillSwap Member' }}</p>
                    @if($user->location)
                    <p class="text-sm text-gray-400"><i class="fas fa-map-marker-alt mr-1"></i>{{ $user->location }}</p>
                    @endif

                    <div class="flex items-center space-x-4 my-4 py-4 border-t border-b border-gray-100">
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $user->average_rating }}</p>
                            <p class="text-xs text-gray-500">Rating</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $user->completed_swaps }}</p>
                            <p class="text-xs text-gray-500">Swaps</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $user->total_reviews }}</p>
                            <p class="text-xs text-gray-500">Reviews</p>
                        </div>
                        <div class="text-center">
                            <p class="text-xl font-bold text-gray-800">{{ $user->total_hours }}</p>
                            <p class="text-xs text-gray-500">Hours</p>
                        </div>
                    </div>

                    @auth
                    @if($canSwap)
                    <div class="space-y-2">
                        <a href="{{ route('swaps.create', $user->id) }}"
                           class="block text-center gradient-bg text-white py-3 rounded-xl font-semibold hover:opacity-90 transition">
                            <i class="fas fa-exchange-alt mr-2"></i>Request Swap
                        </a>
                        <button onclick="saveProfile({{ $user->id }})"
                                class="w-full text-center border-2 border-gray-200 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition">
                            <i class="fas fa-bookmark mr-2"></i>
                            <span id="save-text">{{ $isSaved ? 'Saved' : 'Save Profile' }}</span>
                        </button>
                    </div>
                    @endif
                    @endauth

                    {{-- Social Links --}}
                    @if($user->website || $user->linkedin || $user->twitter || $user->github)
                    <div class="flex space-x-3 mt-4">
                        @if($user->website)
                        <a href="{{ $user->website }}" target="_blank" class="text-gray-400 hover:text-purple-600">
                            <i class="fas fa-globe"></i>
                        </a>
                        @endif
                        @if($user->linkedin)
                        <a href="{{ $user->linkedin }}" target="_blank" class="text-gray-400 hover:text-blue-600">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        @endif
                        @if($user->twitter)
                        <a href="{{ $user->twitter }}" target="_blank" class="text-gray-400 hover:text-blue-400">
                            <i class="fab fa-twitter"></i>
                        </a>
                        @endif
                        @if($user->github)
                        <a href="{{ $user->github }}" target="_blank" class="text-gray-400 hover:text-gray-800">
                            <i class="fab fa-github"></i>
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Skills Offered --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-chalkboard-teacher text-purple-500 mr-2"></i>Can Teach
                </h3>
                <div class="space-y-2">
                    @forelse($user->skillsOffered as $skill)
                    <div class="flex items-center justify-between p-2 bg-purple-50 rounded-xl">
                        <span class="font-medium text-gray-800 text-sm">{{ $skill->name }}</span>
                        <span class="text-xs px-2 py-1 bg-purple-200 text-purple-800 rounded-full capitalize">
                            {{ $skill->pivot->level }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-500 text-sm">No skills listed yet</p>
                    @endforelse
                </div>
            </div>

            {{-- Skills Wanted --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">
                    <i class="fas fa-graduation-cap text-green-500 mr-2"></i>Wants to Learn
                </h3>
                <div class="space-y-2">
                    @forelse($user->skillsWanted as $skill)
                    <div class="flex items-center justify-between p-2 bg-green-50 rounded-xl">
                        <span class="font-medium text-gray-800 text-sm">{{ $skill->name }}</span>
                        <span class="text-xs px-2 py-1 bg-green-200 text-green-800 rounded-full capitalize">
                            {{ $skill->pivot->level }}
                        </span>
                    </div>
                    @empty
                    <p class="text-gray-500 text-sm">No skills listed yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- About --}}
            @if($user->bio)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-800 mb-4">About</h3>
                <p class="text-gray-600 leading-relaxed">{{ $user->bio }}</p>
            </div>
            @endif

            {{-- Reviews --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-gray-800">
                        Reviews ({{ $user->reviewsReceived->count() }})
                    </h3>
                    <div class="flex items-center space-x-1">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= round($user->average_rating) ? 'text-yellow-400' : 'text-gray-300' }} text-sm"></i>
                        @endfor
                        <span class="font-bold text-gray-800 ml-1">{{ number_format($user->average_rating, 1) }}</span>
                    </div>
                </div>
                <div class="space-y-4">
                    @forelse($user->reviewsReceived->take(5) as $review)
                    <div class="border-b border-gray-100 pb-4 last:border-0">
                        <div class="flex items-start space-x-3">
                            <img src="{{ $review->reviewer->avatar_url }}" alt="{{ $review->reviewer->name }}"
                                 class="w-10 h-10 rounded-full object-cover">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold text-gray-800">{{ $review->reviewer->name }}</p>
                                    <div class="flex items-center space-x-1">
                                        @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->title)
                                <p class="font-medium text-gray-700 text-sm mt-1">{{ $review->title }}</p>
                                @endif
                                @if($review->comment)
                                <p class="text-gray-600 text-sm mt-1">{{ $review->comment }}</p>
                                @endif
                                <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <div class="text-4xl mb-2">⭐</div>
                        <p class="text-gray-500">No reviews yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
async function saveProfile(userId) {
    const res = await fetch(`/profile/save/${userId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    });
    const data = await res.json();
    document.getElementById('save-text').textContent = data.saved ? 'Saved ✓' : 'Save Profile';
}
</script>
@endpush

@endsection
