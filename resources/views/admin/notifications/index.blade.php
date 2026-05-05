@extends('layouts.admin')

@section('title', 'Quản lý thông báo')
@section('header_title', 'Quản lý thông báo')
@section('header_subtitle', 'Xem và quản lý thông báo đã gửi')

@section('content')
<div class="p-6">
    
    <!-- Header Actions -->
    <div class="mb-6 flex justify-between items-center">
        <div>
            <p class="text-gray-600">Tổng số: <span class="font-semibold">{{ $notifications->total() }}</span> thông báo</p>
        </div>
        <a href="{{ route('admin.notifications.create') }}" class="btn-primary">
            ➕ Gửi thông báo mới
        </a>
    </div>

    <!-- Notifications Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Người nhận</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thông báo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loại</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thời gian</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($notifications as $notification)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $notification->user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $notification->user->email }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-start gap-3">
                            <span class="text-2xl">{{ $notification->icon }}</span>
                            <div>
                                <div class="font-semibold text-gray-900">{{ $notification->title }}</div>
                                <div class="text-sm text-gray-600 line-clamp-2">{{ $notification->message }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $notification->type === 'promotion' ? 'bg-purple-100 text-purple-700' : '' }}
                            {{ $notification->type === 'announcement' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $notification->type === 'order_update' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $notification->type === 'system' ? 'bg-gray-100 text-gray-700' : '' }}
                            {{ $notification->type === 'lucky_spin' ? 'bg-pink-100 text-pink-700' : '' }}">
                            {{ ucfirst($notification->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($notification->is_read)
                            <span class="text-green-600 text-sm">✓ Đã đọc</span>
                        @else
                            <span class="text-gray-400 text-sm">Chưa đọc</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $notification->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.notifications.destroy', $notification) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Xóa thông báo này?')" 
                                    class="text-red-600 hover:text-red-700">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Chưa có thông báo nào
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
