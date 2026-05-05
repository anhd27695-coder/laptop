@extends('layouts.app')

@section('title', 'Đơn hàng của tôi - NextTech')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="section-container py-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Đơn hàng của tôi</h1>
                <p class="text-gray-600">Quản lý và theo dõi đơn hàng của bạn</p>
            </div>

            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $order->order_number }}</h3>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    @php
                                        $statusConfig = [
                                            'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-yellow-100 text-yellow-800'],
                                            'processing' => ['label' => 'Đang xử lý', 'class' => 'bg-blue-100 text-blue-800'],
                                            'shipped' => ['label' => 'Đang giao', 'class' => 'bg-purple-100 text-purple-800'],
                                            'delivered' => ['label' => 'Đã giao', 'class' => 'bg-green-100 text-green-800'],
                                            'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-red-100 text-red-800'],
                                        ];
                                        $status = $statusConfig[$order->status] ?? ['label' => $order->status, 'class' => 'bg-gray-100 text-gray-800'];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $status['class'] }}">
                                        {{ $status['label'] }}
                                    </span>
                                </div>
                            </div>

                            <!-- Order Items Preview -->
                            <div class="space-y-3 mb-4">
                                @foreach($order->items->take(2) as $item)
                                    <div class="flex gap-3">
                                        @if($item->product && $item->product->main_image)
                                            <img src="{{ asset('storage/' . $item->product->main_image) }}" 
                                                 alt="{{ $item->product_name }}" 
                                                 class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                            <p class="text-sm text-gray-500">Số lượng: {{ $item->quantity }} × {{ number_format($item->price, 0, ',', '.') }}₫</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-blue-600">{{ number_format($item->subtotal, 0, ',', '.') }}₫</p>
                                        </div>
                                    </div>
                                @endforeach
                                @if($order->items->count() > 2)
                                    <p class="text-sm text-gray-500">Và {{ $order->items->count() - 2 }} sản phẩm khác...</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-gray-200">
                                <div>
                                    <p class="text-sm text-gray-600">Tổng tiền</p>
                                    <p class="text-xl font-bold text-gray-900">{{ number_format($order->total, 0, ',', '.') }}₫</p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('orders.show', $order) }}" class="btn-secondary">
                                        Xem chi tiết
                                    </a>
                                    @if(in_array($order->status, ['pending', 'processing']))
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                                    onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
                                                Hủy đơn
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links('pagination::simple') }}
                </div>
            @else
                <div class="bg-white rounded-2xl p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Chưa có đơn hàng nào</h2>
                    <p class="text-gray-600 mb-6">Bạn chưa có đơn hàng nào. Hãy bắt đầu mua sắm ngay!</p>
                    <a href="{{ route('products.index') }}" class="btn-primary inline-block">
                        Khám phá sản phẩm
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
