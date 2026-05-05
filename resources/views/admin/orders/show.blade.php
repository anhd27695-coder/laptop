@extends('layouts.admin')

@php
/** @var \App\Models\Order $order */
@endphp

@section('title', 'Chi tiết đơn hàng #' . $order->order_number)

@section('header_title', 'Chi tiết đơn hàng')
@section('header_subtitle', 'Mã đơn: ' . $order->order_number)

@section('content')
<div class="p-6">
    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Order Items --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sản phẩm</h3>
                
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        @php /** @var \App\Models\OrderItem $item */ @endphp
                        <div class="flex gap-4 pb-4 border-b border-gray-100 last:border-0">
                            @if($item->product?->main_image)
                                <img src="{{ asset('storage/' . $item->product?->main_image) }}" 
                                     alt="{{ $item->product_name }}" 
                                     class="w-16 h-16 rounded-lg object-cover"
                                     onerror="this.src='https://placehold.co/100x100?text=Product'">
                            @else
                                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $item->product_name }}</h4>
                                <p class="text-sm text-gray-500">Số lượng: {{ $item->quantity }}</p>
                                <p class="text-sm font-semibold text-gray-900 mt-1">
                                    {{ number_format((float) ($item->price ?? 0), 0, ',', '.') }}₫ x {{ $item->quantity }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    {{ number_format((float) ($item->price ?? 0) * (int) $item->quantity, 0, ',', '.') }}₫
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="mt-6 pt-6 border-t border-gray-200 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tạm tính:</span>
                        <span class="font-medium">{{ number_format((float) ($order->subtotal ?? 0), 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Phí vận chuyển:</span>
                        <span class="font-medium">{{ number_format((float) ($order->shipping_cost ?? 0), 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold pt-2 border-t">
                        <span>Tổng cộng:</span>
                        <span class="text-blue-600">{{ number_format((float) ($order->total ?? 0), 0, ',', '.') }}₫</span>
                    </div>
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin giao hàng</h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex">
                        <span class="text-gray-600 w-32 shrink-0">Người nhận:</span>
                        <span class="font-medium text-gray-900">{{ $order->customer_name }}</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-600 w-32 shrink-0">Số điện thoại:</span>
                        <span class="font-medium text-gray-900">{{ $order->customer_phone }}</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-600 w-32 shrink-0">Địa chỉ:</span>
                        <span class="font-medium text-gray-900">{{ $order->shipping_address }}</span>
                    </div>
                    @if($order->shipping_city)
                        <div class="flex">
                            <span class="text-gray-600 w-32 shrink-0">Thành phố:</span>
                            <span class="font-medium text-gray-900">{{ $order->shipping_city }}</span>
                        </div>
                    @endif
                    @if($order->notes)
                        <div class="flex">
                            <span class="text-gray-600 w-32">Ghi chú:</span>
                            <span class="text-gray-900">{{ $order->notes }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Status Update --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Cập nhật trạng thái</h3>
                
                @if($order->status === 'completed')
                    <div class="text-center py-4">
                        <div class="text-green-600 mb-2">
                            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600">Đơn hàng đã hoàn tất</p>
                        <p class="text-xs text-gray-500 mt-1">Khách hàng đã xác nhận nhận hàng</p>
                    </div>
                @else
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <select name="status" class="input-field mb-3">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Đang giao</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Đã giao</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                        
                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            Cập nhật
                        </button>
                    </form>
                @endif
            </div>

            {{-- Payment Confirmation for COD --}}
            @if($order->payment_method === 'cod')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Xác nhận thanh toán COD</h3>

                    {{-- note when order already completed but payment not handled --}}
                    @if($order->status === 'completed' && $order->payment_status !== 'paid' && !str_contains($order->notes ?? '', 'Admin đã xác nhận nhận tiền COD'))
                        <p class="text-sm text-gray-600 mb-3">Đơn hàng đã hoàn tất, tuy nhiên thanh toán COD chưa được admin xác nhận. Vui lòng kiểm tra lại và cập nhật nếu cần.</p>
                    @endif

                    @if($order->payment_status === 'paid')
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="text-sm font-medium text-green-800">Khách hàng đã xác nhận thanh toán</span>
                            </div>
                            <p class="text-xs text-green-700 mt-1">Vui lòng xác nhận đã nhận tiền để cập nhật doanh thu.</p>
                        </div>
                    @else
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                <span class="text-sm font-medium text-blue-800">Thanh toán khi nhận hàng</span>
                            </div>
                            <p class="text-xs text-blue-700 mt-1">Nhấn "Đã nhận tiền" khi đã nhận được tiền từ khách hàng.</p>
                        </div>
                    @endif

                    @if(!str_contains($order->notes ?? '', 'Admin đã xác nhận nhận tiền COD'))
                        <form action="{{ route('admin.orders.confirm-payment-received', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            
                            <button type="submit" onclick="return confirm('Xác nhận đã nhận tiền từ khách hàng?')" 
                                    class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                💰 Đã nhận tiền
                            </button>
                        </form>
                    @else
                        <div class="w-full px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-center font-medium">
                            ✅ Đã xác nhận nhận tiền
                        </div>
                    @endif
                </div>
            @endif

            {{-- Order Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin đơn hàng</h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Khách hàng:</span>
                        <span class="font-medium text-gray-900">{{ $order->user?->name ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Email:</span>
                        <span class="font-medium text-gray-900">{{ $order->user?->email ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Thanh toán:</span>
                        <span class="font-medium text-gray-900">
                            @if($order->payment_method === 'cod')
                                COD
                            @elseif($order->payment_method === 'momo')
                                MoMo
                            @else
                                {{ strtoupper($order->payment_method) }}
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Trạng thái thanh toán:</span>
                        <span class="font-medium 
                            @if($order->payment_status === 'paid') text-green-600
                            @elseif($order->payment_status === 'pending') text-yellow-600
                            @elseif($order->payment_status === 'failed') text-red-600
                            @else text-gray-900
                            @endif">
                            @if($order->payment_status === 'paid')
                                ✅ Đã thanh toán
                            @elseif($order->payment_status === 'pending')
                                ⏳ Chờ thanh toán
                            @elseif($order->payment_status === 'failed')
                                ❌ Thất bại
                            @else
                                {{ ucfirst($order->payment_status) }}
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Ngày đặt:</span>
                        <span class="font-medium text-gray-900">{{ $order->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- Back Button --}}
            <a href="{{ route('admin.orders.index') }}" class="block w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-center rounded-lg transition-colors">
                Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection
