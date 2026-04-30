@extends('layouts.app')
@section('title', 'Notifications')
@section('content')

<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Notifications</h1>
        <div class="flex gap-3">
            <a href="{{ route('notifications.readAll') }}"
               class="text-sm text-purple-600 hover:underline font-medium">Mark all read</a>
            <a href="{{ route('notifications.destroyAll') }}"
               class="text-sm text-red-500 hover:underline font-medium">Clear all</a>
        </div>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
        <div class="bg-white rounded-2xl shadow-sm border {{ !$notification->is_read ? 'border-purple-200' : 'border-gray-100' }} p-5
                    {{ !$notification->is_read ? 'bg-purple-50' : '' }}">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0"
                     style="background-color: {{ $notification->color }}20">
                    {{ $notification->icon ?? '🔔' }}
                </div>
                <div class="flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-bold text-gray-800">{{ $notification->title }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $notification->body }}</p>
                            <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center space-x-2 ml-4">
                            @if(!$notification->is_read)
                            <button onclick="markRead({{ $notification->id }}, this)"
                                    class="text-xs text-purple-600 hover:underline">Mark read</button>
                            @endif
                            <button onclick="deleteNotif({{ $notification->id }}, this)"
                                    class="text-xs text-red-400 hover:text-red-600">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @if($notification->action_url)
                    <a href="{{ $notification->action_url }}"
                       class="inline-block mt-3 text-sm text-purple-600 font-semibold hover:underline">
                        View Details →
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
            <div class="text-6xl mb-4">🔔</div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No notifications</h3>
            <p class="text-gray-500">You're all caught up!</p>
        </div>
        @endforelse
    </div>

    {{ $notifications->links() }}
</div>

@push('scripts')
<script>
async function markRead(id, btn) {
    await fetch(`/notifications/${id}/read`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    btn.closest('.bg-purple-50')?.classList.remove('bg-purple-50', 'border-purple-200');
    btn.remove();
}

async function deleteNotif(id, btn) {
    await fetch(`/notifications/${id}/delete`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    btn.closest('.rounded-2xl').remove();
}
</script>
@endpush

@endsection