@extends('layouts.admin')

@section('title', 'Quản lý Voucher')

@section('header_title', 'Quản lý Voucher')
@section('header_subtitle', 'Danh sách tất cả mã giảm giá')

@section('content')
<div class="p-6">
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <div class="text-sm text-gray-600">
            Tổng số: <span class="font-semibold">{{ $vouchers->total() }}</span> voucher
        </div>
        <a href="{{ route('admin.vouchers.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Thêm voucher</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Mã</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Tên</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Giảm giá</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Điều kiện</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Sử dụng</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Thời hạn</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Trạng thái</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($vouchers as $voucher)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <code class="px-3 py-1 bg-blue-50 text-blue-700 rounded font-bold text-sm">{{ $voucher->code }}</code>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $voucher->name }}</div>
                                @if($voucher->description)
                                    <div class="text-sm text-gray-500 line-clamp-1">{{ Str::limit($voucher->description, 40) }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($voucher->type === 'percentage')
                                    <span class="font-semibold text-green-600">{{ $voucher->value }}%</span>
                                    @if($voucher->max_discount)
                                        <div class="text-xs text-gray-500">Tối đa: {{ number_format($voucher->max_discount, 0, ',', '.') }}₫</div>
                                    @endif
                                @else
                                    <span class="font-semibold text-green-600">{{ number_format($voucher->value, 0, ',', '.') }}₫</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                @if($voucher->min_order_value > 0)
                                    Đơn tối thiểu: {{ number_format($voucher->min_order_value, 0, ',', '.') }}₫
                                @else
                                    Không yêu cầu
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="text-gray-900">{{ $voucher->used_count }} / {{ $voucher->usage_limit ?? '∞' }}</div>
                                @if($voucher->usage_limit)
                                    @php
                                        $percentage = ($voucher->used_count / $voucher->usage_limit) * 100;
                                    @endphp
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ min($percentage, 100) }}%"></div>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div>{{ $voucher->start_date->format('d/m/Y') }}</div>
                                <div>{{ $voucher->end_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($voucher->isValid())
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">Hoạt động</span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Không khả dụng</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="Sửa">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.vouchers.destroy', $voucher) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Bạn có chắc muốn xóa voucher này?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Xóa">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                                <p class="mt-4 text-gray-500">Chưa có voucher nào</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vouchers->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $vouchers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
