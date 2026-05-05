@extends('layouts.app')

@section('title', 'Thông báo - NextTech')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-900">🔔 Thông báo</h1>
            @if($notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                    Đánh dấu tất cả đã đọc
                </button>
            </form>
            @endif
        </div>

        <!-- Notifications List -->
        @if($notifications->count() > 0)
            <div class="space-y-3">
                @foreach($notifications as $notification)
                <a href="{{ $notification->link ?? '#' }}" 
                   class="block bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow {{ !$notification->is_read ? 'bg-blue-50/30 border-blue-200' : '' }}">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl flex-shrink-0">{{ $notification->icon }}</div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">{{ $notification->title }}</h3>
                                    <p class="text-gray-600 text-sm">{{ $notification->message }}</p>
                                </div>
                                @if(!$notification->is_read)
                                <span class="flex-shrink-0 w-2 h-2 bg-blue-600 rounded-full"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 mt-2">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Chưa có thông báo nào</h3>
                <p class="text-gray-500">Các thông báo của bạn sẽ hiển thị ở đây</p>
            </div>
        @endif
    </div>
</div>
@endsection
