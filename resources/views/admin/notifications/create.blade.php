@extends('layouts.admin')

@section('title', 'Gửi thông báo')
@section('header_title', 'Gửi thông báo')
@section('header_subtitle', 'Gửi thông báo đến người dùng')

@section('content')
<div class="p-6">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            
            <form action="{{ route('admin.notifications.store') }}" method="POST">
                @csrf
                
                <!-- Recipients -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Người nhận *</label>
                    <div class="space-y-2 max-h-64 overflow-y-auto border border-gray-200 rounded-lg p-4">
                        <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                            <input type="checkbox" id="select-all" class="rounded text-blue-600 mr-3">
                            <span class="font-semibold text-gray-900">Chọn tất cả</span>
                        </label>
                        <hr>
                        @foreach($users as $user)
                        <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                            <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" class="user-checkbox rounded text-blue-600 mr-3">
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $user->email }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @error('user_ids')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Loại thông báo *</label>
                    <select name="type" class="input-field" required>
                        <option value="promotion">🎁 Khuyến mãi</option>
                        <option value="announcement">📢 Thông báo</option>
                        <option value="order_update">📦 Cập nhật đơn hàng</option>
                        <option value="system">⚙️ Hệ thống</option>
                    </select>
                </div>

                <!-- Icon -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Icon *</label>
                    <div class="grid grid-cols-8 gap-2">
                        @foreach(['🎁', '📢', '📦', '⚙️', '🎉', '💰', '🔔', '⭐', '🎯', '🚀', '💎', '🏆'] as $emoji)
                        <label class="cursor-pointer">
                            <input type="radio" name="icon" value="{{ $emoji }}" class="hidden peer" {{ $loop->first ? 'checked' : '' }}>
                            <div class="text-3xl text-center p-3 border-2 border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 hover:border-blue-300 transition-colors">
                                {{ $emoji }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Title -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tiêu đề *</label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="input-field @error('title') border-red-500 @enderror" 
                           placeholder="VD: Flash Sale 50% - Chỉ hôm nay!"
                           required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Message -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nội dung *</label>
                    <textarea name="message" rows="4" 
                              class="input-field @error('message') border-red-500 @enderror" 
                              placeholder="Nhập nội dung thông báo..."
                              required>{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Link -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Link (tùy chọn)</label>
                    <input type="url" name="link" value="{{ old('link') }}" 
                           class="input-field" 
                           placeholder="https://...">
                    <p class="mt-1 text-xs text-gray-500">Link để chuyển hướng khi click vào thông báo</p>
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary">
                        📤 Gửi thông báo
                    </button>
                    <a href="{{ route('admin.notifications.index') }}" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Select all functionality
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.user-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Update select-all when individual checkboxes change
document.querySelectorAll('.user-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const allCheckboxes = document.querySelectorAll('.user-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
        document.getElementById('select-all').checked = allCheckboxes.length === checkedCheckboxes.length;
    });
});
</script>
@endsection
