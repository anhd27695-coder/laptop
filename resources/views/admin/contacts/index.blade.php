@extends('layouts.admin')

@section('title', 'Quản lý Tin nhắn Liên hệ')

@section('content')
<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">📨 Quản lý Tin nhắn Liên hệ</h1>
        <p class="text-gray-600 mt-1">Xem và quản lý các tin nhắn từ khách hàng</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Tổng tin nhắn</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Chưa đọc</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['unread'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Đã đọc</p>
                    <p class="text-2xl font-bold text-gray-600">{{ $stats['read'] }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Đã trả lời</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['replied'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex flex-wrap gap-4">
            <!-- Status Filter -->
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
                <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>Chưa đọc</option>
                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Đã đọc</option>
                <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Đã trả lời</option>
            </select>

            <!-- Search -->
            <div class="flex-1 min-w-[300px]">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm kiếm theo tên, email, tiêu đề..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tìm kiếm
            </button>
        </form>
    </div>

    <!-- Contacts Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                        #
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Người gửi
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Tiêu đề
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Trạng thái
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Thời gian
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Thao tác
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($contacts as $contact)
                <!-- Main Row -->
                <tr class="{{ $contact->isUnread() ? 'bg-blue-50' : '' }} hover:bg-gray-50 cursor-pointer" 
                    onclick="toggleRow({{ $contact->id }})">
                    <td class="px-6 py-4">
                        <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="icon-{{ $contact->id }}" class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr($contact->name, 0, 1) }}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900 {{ $contact->isUnread() ? 'font-bold' : '' }}">
                                    {{ $contact->name }}
                                </div>
                                <div class="text-sm text-gray-500">{{ $contact->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900 {{ $contact->isUnread() ? 'font-semibold' : '' }}">
                            {{ Str::limit($contact->subject, 50) }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $contact->status_badge }}">
                            {{ $contact->status_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $contact->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium" onclick="event.stopPropagation()">
                        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" 
                              method="POST" 
                              class="inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa tin nhắn này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                
                <!-- Expandable Detail Row -->
                <tr id="detail-{{ $contact->id }}" class="hidden bg-gray-50">
                    <td colspan="6" class="px-6 py-6">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Contact Details -->
                            <div class="lg:col-span-2 space-y-4">
                                <div class="bg-white rounded-lg p-6 shadow-sm">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Chi tiết tin nhắn</h3>
                                    
                                    <div class="space-y-3">
                                        <div>
                                            <label class="text-sm font-medium text-gray-500">Họ tên:</label>
                                            <p class="text-gray-900">{{ $contact->name }}</p>
                                        </div>
                                        
                                        <div>
                                            <label class="text-sm font-medium text-gray-500">Email:</label>
                                            <p class="text-gray-900">
                                                <a href="mailto:{{ $contact->email }}" class="text-blue-600 hover:text-blue-800">
                                                    {{ $contact->email }}
                                                </a>
                                            </p>
                                        </div>
                                        
                                        @if($contact->phone)
                                        <div>
                                            <label class="text-sm font-medium text-gray-500">Số điện thoại:</label>
                                            <p class="text-gray-900">
                                                <a href="tel:{{ $contact->phone }}" class="text-blue-600 hover:text-blue-800">
                                                    {{ $contact->phone }}
                                                </a>
                                            </p>
                                        </div>
                                        @endif
                                        
                                        <div>
                                            <label class="text-sm font-medium text-gray-500">Tiêu đề:</label>
                                            <p class="text-gray-900 font-semibold">{{ $contact->subject }}</p>
                                        </div>
                                        
                                        <div>
                                            <label class="text-sm font-medium text-gray-500">Nội dung:</label>
                                            <div class="mt-2 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                                <p class="text-gray-900 whitespace-pre-wrap">{{ $contact->message }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-4 pt-4 border-t">
                                            <span class="text-sm text-gray-500">
                                                Gửi lúc: {{ $contact->created_at->format('d/m/Y H:i') }}
                                            </span>
                                            @if($contact->read_at)
                                            <span class="text-sm text-gray-500">
                                                Đã đọc: {{ $contact->read_at->format('d/m/Y H:i') }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Reply Form -->
                            <div class="lg:col-span-1">
                                <div class="bg-white rounded-lg p-6 shadow-sm">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Gửi thông báo</h3>
                                    
                                    @if($contact->status === 'replied')
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span class="text-sm font-medium text-green-800">Đã trả lời</span>
                                            </div>
                                            @if($contact->replied_at)
                                            <p class="text-xs text-green-700 mt-1">Lúc: {{ $contact->replied_at->format('d/m/Y H:i') }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <form id="replyForm-{{ $contact->id }}" class="space-y-4">
                                            @csrf
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                                    Nội dung thông báo <span class="text-red-500">*</span>
                                                </label>
                                                <textarea id="reply_message-{{ $contact->id }}" 
                                                          name="reply_message" 
                                                          rows="6" 
                                                          required
                                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                                          placeholder="Nhập nội dung thông báo..."></textarea>
                                                <span class="text-red-500 text-sm hidden" id="reply-error-{{ $contact->id }}"></span>
                                            </div>
                                            
                                            <button type="button" 
                                                    onclick="sendReply({{ $contact->id }})"
                                                    id="replyBtn-{{ $contact->id }}"
                                                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all flex items-center justify-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>
                                                <span>Gửi thông báo</span>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <div class="border-t pt-4 mt-4">
                                        <p class="text-sm text-gray-600">
                                            💡 Phản hồi sẽ được gửi dưới dạng thông báo nội bộ trong tài khoản của người dùng
                                        </p>
                                    </div>
                                        </a>
                                    </div>
                                    
                                    <div class="border-t pt-4 mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            Đánh dấu trạng thái
                                        </label>
                                        <div class="space-y-2">
                                            @if($contact->status !== 'read')
                                            <form action="{{ route('admin.contacts.read', $contact->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-sm">
                                                    Đánh dấu đã đọc
                                                </button>
                                            </form>
                                            @endif
                                            
                                            @if($contact->status !== 'replied')
                                            <form action="{{ route('admin.contacts.replied', $contact->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm">
                                                    Đánh dấu đã trả lời
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="mt-4 text-lg">Chưa có tin nhắn nào</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($contacts->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $contacts->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function toggleRow(id) {
    const detailRow = document.getElementById('detail-' + id);
    const icon = document.getElementById('icon-' + id);
    
    if (detailRow.classList.contains('hidden')) {
        // Close all other rows
        document.querySelectorAll('[id^="detail-"]').forEach(row => {
            row.classList.add('hidden');
        });
        document.querySelectorAll('[id^="icon-"]').forEach(ic => {
            ic.classList.remove('rotate-90');
        });
        
        // Open this row
        detailRow.classList.remove('hidden');
        icon.classList.add('rotate-90');
    } else {
        detailRow.classList.add('hidden');
        icon.classList.remove('rotate-90');
    }
}

// Send reply function
async function sendReply(contactId) {
    const form = document.getElementById('replyForm-' + contactId);
    const replyMessage = document.getElementById('reply_message-' + contactId).value;
    const replyBtn = document.getElementById('replyBtn-' + contactId);
    const replyError = document.getElementById('reply-error-' + contactId);
    
    // Clear previous errors
    replyError.classList.add('hidden');
    replyError.textContent = '';
    
    // Validate
    if (!replyMessage.trim() || replyMessage.length < 10) {
        replyError.textContent = 'Nội dung trả lời phải có ít nhất 10 ký tự';
        replyError.classList.remove('hidden');
        return;
    }
    
    // Show loading
    const originalBtnText = replyBtn.innerHTML;
    replyBtn.disabled = true;
    replyBtn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Đang gửi thông báo...</span>';
    
    try {
        const response = await fetch('{{ url("admin/contacts") }}/' + contactId + '/reply', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                reply_message: replyMessage
            })
        });
        
        const result = await response.json();
        
        if (response.ok && result.success) {
            // Reload page to show updated status
            location.reload();
        } else {
            replyError.textContent = result.message || 'Có lỗi xảy ra, vui lòng thử lại!';
            replyError.classList.remove('hidden');
        }
    } catch (error) {
        console.error('Error:', error);
        replyError.textContent = 'Có lỗi xảy ra, vui lòng thử lại!';
        replyError.classList.remove('hidden');
    } finally {
        replyBtn.disabled = false;
        replyBtn.innerHTML = originalBtnText;
    }
}
</script>
@endsection
