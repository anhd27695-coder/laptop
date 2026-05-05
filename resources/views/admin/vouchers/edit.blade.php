@extends('layouts.admin')

@section('title', 'Sửa Voucher')

@section('header_title', 'Sửa Voucher')
@section('header_subtitle', 'Cập nhật thông tin mã giảm giá')

@section('content')
<div class="p-6">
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

    <form action="{{ route('admin.vouchers.update', $voucher) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin cơ bản</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mã voucher *</label>
                            <input type="text" name="code" value="{{ old('code', $voucher->code) }}" 
                                   class="input-field uppercase" 
                                   required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tên voucher *</label>
                            <input type="text" name="name" value="{{ old('name', $voucher->name) }}" 
                                   class="input-field"
                                   required>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                        <textarea name="description" rows="3" class="input-field">{{ old('description', $voucher->description) }}</textarea>
                    </div>
                </div>

                {{-- Discount Settings --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Cài đặt giảm giá</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Loại giảm giá *</label>
                            <select name="type" class="input-field" required>
                                <option value="percentage" {{ old('type', $voucher->type) === 'percentage' ? 'selected' : '' }}>Phần trăm (%)</option>
                                <option value="fixed" {{ old('type', $voucher->type) === 'fixed' ? 'selected' : '' }}>Số tiền cố định (₫)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giá trị *</label>
                            <input type="number" name="value" value="{{ old('value', $voucher->value) }}" 
                                   class="input-field" 
                                   min="0" step="0.01"
                                   required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giá trị đơn hàng tối thiểu</label>
                            <input type="number" name="min_order_value" value="{{ old('min_order_value', $voucher->min_order_value) }}" 
                                   class="input-field" 
                                   min="0" step="1000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giảm tối đa (chỉ %)</label>
                            <input type="number" name="max_discount" value="{{ old('max_discount', $voucher->max_discount) }}" 
                                   class="input-field" 
                                   min="0" step="1000">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Validity Period --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thời hạn</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ngày bắt đầu *</label>
                            <input type="datetime-local" name="start_date" value="{{ old('start_date', $voucher->start_date->format('Y-m-d\TH:i')) }}" 
                                   class="input-field" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ngày kết thúc *</label>
                            <input type="datetime-local" name="end_date" value="{{ old('end_date', $voucher->end_date->format('Y-m-d\TH:i')) }}" 
                                   class="input-field" required>
                        </div>
                    </div>
                </div>

                {{-- Usage Limit --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Giới hạn sử dụng</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Số lần sử dụng tối đa</label>
                        <input type="number" name="usage_limit" value="{{ old('usage_limit', $voucher->usage_limit) }}" 
                               class="input-field" 
                               min="1">
                        <p class="mt-1 text-xs text-gray-500">Để trống nếu không giới hạn</p>
                    </div>
                    <div class="mt-3 text-sm text-gray-600">
                        Đã sử dụng: <span class="font-semibold">{{ $voucher->used_count }}</span> lần
                    </div>
                </div>

                {{-- Status --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Trạng thái</h3>
                    
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $voucher->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Kích hoạt voucher</span>
                    </label>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Cập nhật</span>
                    </button>
                    <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                        Hủy
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
