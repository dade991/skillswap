@extends('layouts.app')

@section('content')
<div class="flex">
    @include('admin.partials.sidebar')
    
    <div class="flex-1 p-8 bg-gray-100">
        <h1 class="text-3xl font-bold mb-8">Manage Swaps</h1>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Participants</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($swaps as $swap)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">#{{ $swap->id }}</td>
                        <td class="px-6 py-4">
                            <p class="font-semibold">{{ $swap->title }}</p>
                            @if($swap->is_disputed)
                            <span class="text-xs text-red-600">⚠️ Disputed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <p>{{ $swap->requester->name }}</p>
                            <p class="text-gray-500">↔</p>
                            <p>{{ $swap->receiver->name }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full 
                                @if($swap->status === 'completed') bg-green-100 text-green-800
                                @elseif($swap->status === 'ongoing') bg-blue-100 text-blue-800
                                @elseif($swap->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($swap->status === 'disputed') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($swap->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ ucfirst($swap->type) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $swap->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex gap-2">
                                <a href="{{ route('swaps.show', $swap->id) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                @if($swap->is_disputed)
                                <form method="POST" action="{{ route('admin.swaps.resolve', $swap->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800">Resolve</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No swaps found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $swaps->links() }}
        </div>
    </div>
</div>
@endsection
