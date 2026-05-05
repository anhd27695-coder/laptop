@extends('layouts.admin')

@section('title', 'Chỉnh sửa Flash Sale')

@section('header_title', 'Chỉnh sửa Flash Sale')
@section('header_subtitle', 'Cập nhật thông tin chương trình Flash Sale')

@section('content')
<div class="p-6">
    {{-- Success/Error Messages --}}
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <strong>Có lỗi xảy ra:</strong>
            </div>
            <ul class="list-disc list-inside ml-7">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.flash-sales.update', $flashSale->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin cơ bản</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tên Flash Sale *</label>
                            <input type="text" name="name" value="{{ old('name', $flashSale->name) }}" 
                                   class="input-field @error('name') border-red-500 @enderror" 
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                            <textarea name="description" rows="4" 
                                      class="input-field">{{ old('description', $flashSale->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Schedule --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thời gian chạy</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bắt đầu *</label>
                            <input type="datetime-local" name="start_at" 
                                   value="{{ old('start_at', $flashSale->start_at->format('Y-m-d\TH:i')) }}" 
                                   class="input-field @error('start_at') border-red-500 @enderror" 
                                   required>
                            @error('start_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kết thúc *</label>
                            <input type="datetime-local" name="end_at" 
                                   value="{{ old('end_at', $flashSale->end_at->format('Y-m-d\TH:i')) }}" 
                                   class="input-field @error('end_at') border-red-500 @enderror" 
                                   required>
                            @error('end_at')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Configuration --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Cấu hình chương trình</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giảm giá tối đa (%) *</label>
                            <input type="number" name="max_discount_percentage" 
                                   value="{{ old('max_discount_percentage', $flashSale->max_discount_percentage) }}" 
                                   class="input-field @error('max_discount_percentage') border-red-500 @enderror" 
                                   min="5" max="100"
                                   required>
                            <p class="mt-1 text-sm text-gray-500">Mức giảm tối đa (5-100%)</p>
                            @error('max_discount_percentage')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hình ảnh Banner</label>
                            @if($flashSale->banner_image)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $flashSale->banner_image) }}" 
                                         alt="{{ $flashSale->name }}" 
                                         class="rounded-lg max-h-40 object-cover">
                                </div>
                            @endif
                            <div class="relative">
                                <input type="file" name="banner_image" accept="image/*"
                                       class="hidden" id="banner_image"
                                       onchange="updateFileName(this)">
                                <label for="banner_image" 
                                       class="block px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg text-center cursor-pointer hover:border-blue-400 transition-colors">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span id="fileName" class="text-sm text-gray-600">Chọn hình ảnh (để trống để giữ ảnh cũ)</span>
                                </label>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">JPG, PNG, GIF | Max 2MB</p>
                            <div id="imagePreview" class="mt-4"></div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" id="is_active" 
                                   class="h-4 w-4 text-blue-600 rounded" {{ $flashSale->is_active ? 'checked' : '' }}>
                            <label for="is_active" class="ml-2 text-sm font-medium text-gray-700">
                                Kích hoạt Flash Sale
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Submit Buttons --}}
                <div class="flex gap-3 py-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Lưu thay đổi
                    </button>
                    <a href="{{ route('admin.flash-sales.index') }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-900 font-medium rounded-lg transition-colors">
                        Hủy
                    </a>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Statistics --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Thống kê
                    </h4>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Trạng thái:</span>
                            @php
                                $status = $flashSale->status ?? 'ended';
                            @endphp
                            @if($status === 'active')
                                <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Đang chạy</span>
                            @elseif($status === 'upcoming')
                                <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Sắp tới</span>
                            @else
                                <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Đã kết thúc</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Sản phẩm:</span>
                            <span class="font-semibold text-gray-900">{{ $flashSale->products->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-200">
                            <span class="text-sm text-gray-600">Đã bán:</span>
                            <span class="font-semibold text-gray-900">{{ number_format($flashSale->total_sales ?? 0) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-sm text-gray-600">Doanh thu:</span>
                            <span class="font-semibold text-blue-600">{{ number_format($flashSale->total_revenue ?? 0, 0) }}₫</span>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-xs text-blue-900">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Để quản lý sản phẩm, vui lòng vào trang chi tiết Flash Sale
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function updateFileName(input) {
    const file = input.files[0];
    const fileNameSpan = document.getElementById('fileName');
    
    if (file) {
        fileNameSpan.textContent = file.name;
        
        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = `
                <div class="relative">
                    <img src="${e.target.result}" alt="Preview" class="rounded-lg max-h-64 max-w-full">
                    <button type="button" onclick="clearImage()" class="absolute top-2 right-2 bg-red-600 text-white p-1 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
}

function clearImage() {
    document.getElementById('banner_image').value = '';
    document.getElementById('fileName').textContent = 'Chọn hình ảnh (để trống để giữ ảnh cũ)';
    document.getElementById('imagePreview').innerHTML = '';
}
</script>
@endsection
