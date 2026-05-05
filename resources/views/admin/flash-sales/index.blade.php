@extends('layouts.admin')

@section('title', 'Quản lý Flash Sale')

@section('header_title', 'Quản lý Flash Sale')
@section('header_subtitle', 'Quản lý các chương trình giảm giá sốc của cửa hàng')

@section('content')
<div class="p-6">
    {{-- Filters & Actions --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Bộ lọc</h3>
            <a href="{{ route('admin.flash-sales.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
               title="Tạo Flash Sale mới">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tạo Flash Sale</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.flash-sales.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <input type="text" 
                           name="search" 
                           class="input-field" 
                           placeholder="Tìm kiếm theo tên Flash Sale..." 
                           value="{{ request('search') }}">
                </div>
                <div>
                    <select name="status" class="input-field">
                        <option value="">Tất cả thời gian</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Đang chạy</option>
                        <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Sắp tới</option>
                        <option value="ended" {{ request('status') === 'ended' ? 'selected' : '' }}>Đã kết thúc</option>
                    </select>
                </div>
                <div>
                    <select name="active" class="input-field">
                        <option value="">Tất cả kích hoạt</option>
                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Kích hoạt</option>
                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Tắt</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 h-11 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors min-w-[100px]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Lọc</span>
                    </button>
                    @if(request()->hasAny(['search', 'status', 'active']))
                        <a href="{{ route('admin.flash-sales.index') }}" 
                           class="inline-flex items-center justify-center w-11 h-11 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition-colors"
                           title="Xóa bộ lọc">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Flash Sales Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">
                Danh sách Flash Sale 
                <span class="text-sm font-normal text-gray-500">({{ $flashSales->total() }} Flash Sale)</span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Flash Sale</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Doanh số</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($flashSales as $sale)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    @if($sale->banner_image)
                                        <img src="{{ asset('storage/' . $sale->banner_image) }}" 
                                             alt="{{ $sale->name }}" 
                                             class="w-16 h-16 object-cover rounded-lg bg-gray-100"
                                             onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    @else
                                        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $sale->name }}</div>
                                        <div class="text-sm text-gray-500">{{ Str::limit($sale->description, 50) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="font-medium">{{ $sale->start_at->format('d/m/Y') }} - {{ $sale->end_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $sale->start_at->format('H:i') }} - {{ $sale->end_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 rounded-full">
                                    {{ $sale->products->count() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="text-sm">
                                    <div class="font-semibold text-blue-600">{{ number_format($sale->total_sales ?? 0) }}</div>
                                    <div class="text-xs text-gray-500">{{ number_format($sale->total_revenue ?? 0, 0) }}₫</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    @php
                                        $status = $sale->status ?? 'ended';
                                    @endphp
                                    @if($status === 'active')
                                        <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Đang chạy</span>
                                    @elseif($status === 'upcoming')
                                        <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Sắp tới</span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">Đã kết thúc</span>
                                    @endif
                                    @if($sale->is_active)
                                        <span class="px-3 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-full">Kích hoạt</span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">Tắt</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.flash-sales.show', $sale->id) }}" 
                                       class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors"
                                       title="Xem chi tiết">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.flash-sales.edit', $sale->id) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="Sửa">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.flash-sales.destroy', $sale->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Bạn có chắc muốn xóa Flash Sale này?')">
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
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="mt-4 text-gray-500">Không tìm thấy Flash Sale nào</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($flashSales->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $flashSales->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
