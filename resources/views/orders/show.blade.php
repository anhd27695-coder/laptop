@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->order_number . ' - NextTech')

@section('content')

{{-- 1. BREADCRUMB NAVIGATION --}}
<div class="bg-white border-b border-gray-200">
    <div class="section-container py-4 !py-4"> <!-- Override padding -->
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Trang chủ
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <a href="{{ route('orders.index') }}" class="ml-1 text-sm font-medium text-gray-500 hover:text-blue-600 md:ml-2 transition-colors">Đơn hàng của tôi</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span class="ml-1 text-sm font-medium text-gray-900 md:ml-2">#{{ $order->order_number }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<div class="section-container min-h-screen">
    <div class="max-w-7xl mx-auto space-y-8">

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-xl flex items-center gap-3 shadow-sm">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        {{-- 2. HEADER SECTION --}}
        <div class="card p-6 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2 flex items-center gap-3">
                        Đơn hàng #{{ $order->order_number }}
                    </h1>
                    <p class="text-gray-500 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Đặt ngày {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <div>
                     @php
                        $statusMap = [
                            'pending' => ['label' => 'Chờ xác nhận', 'class' => 'bg-yellow-100 text-yellow-800 ring-yellow-600/20'],
                            'processing' => ['label' => 'Đã xác nhận', 'class' => 'bg-blue-100 text-blue-800 ring-blue-600/20'],
                            'shipped' => ['label' => 'Đang giao hàng', 'class' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20'],
                            'delivered' => ['label' => 'Đã giao hàng', 'class' => 'bg-green-100 text-green-800 ring-green-600/20'],
                            'completed' => ['label' => 'Hoàn thành', 'class' => 'bg-green-100 text-green-800 ring-green-600/20'],
                            'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-red-100 text-red-800 ring-red-600/20'],
                        ];
                        $st = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-gray-100 text-gray-800 display-none'];
                    @endphp
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wide ring-1 ring-inset {{ $st['class'] }}">
                        {{ $st['label'] }}
                    </span>
                </div>
            </div>
        </div>

        @if($order->status === 'cancelled')
            <div class="bg-red-50 border border-red-200 p-6 rounded-2xl flex items-start gap-4">
                <div class="p-2 bg-red-100 rounded-lg text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-red-800 text-lg">Đơn hàng đã bị hủy</h3>
                    <p class="text-red-600 mt-1">Đơn hàng này đã bị hủy. Vui lòng liên hệ bộ phận CSKH nếu bạn cần hỗ trợ thêm hoặc muốn đặt lại.</p>
                </div>
            </div>
        @endif

        {{-- 3. SHIPPING ADDRESS & TIMELINE SECTION --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            {{-- a) Cột trái: ĐỊA CHỈ NHẬN HÀNG --}}
            <div class="lg:col-span-4 flex flex-col h-full">
                <div class="card p-6 md:p-8 h-full flex flex-col">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                        <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-gray-900 uppercase tracking-tight">Địa Chỉ Nhận Hàng</h2>
                    </div>
                    
                    <div class="space-y-4 flex-1">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Người nhận</p>
                            <p class="font-bold text-gray-900 text-lg">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Liên hệ</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_phone }}</p>
                            <p class="font-medium text-gray-900">{{ $order->customer_email }}</p>
                        </div>
                        <div>
                             <p class="text-sm text-gray-500 mb-1">Giao đến</p>
                            <p class="text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-lg border border-gray-100">
                                {{ $order->shipping_address }}, {{ $order->shipping_city }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- b) Cột phải: TIẾN ĐỘ ĐƠN HÀNG --}}
            <div class="lg:col-span-8">
                <div class="card p-6 md:p-8 h-full">
                    <h2 class="text-lg font-bold text-gray-900 uppercase mb-8 pb-4 border-b border-gray-100 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Tiến độ đơn hàng
                    </h2>
                    
                    @php
                        $currentStep = 0;
                        if ($order->status == 'pending') $currentStep = 1;
                        if ($order->status == 'processing') $currentStep = 2; 
                        if ($order->status == 'shipped') $currentStep = 3;
                        if ($order->status == 'delivered') $currentStep = 4;
                        if ($order->status == 'completed') $currentStep = 5;
                        if ($order->status == 'cancelled') $currentStep = 0;
                    
                        $steps = [
                            1 => ['label' => 'Chờ xác nhận', 'desc' => 'Đơn hàng đã được đặt', 'status' => 'pending'],
                            2 => ['label' => 'Đã xác nhận', 'desc' => 'Đơn hàng đã được xác nhận', 'status' => 'confirmed'], 
                            3 => ['label' => 'Đang vận chuyển', 'desc' => 'Đơn hàng đang gửi đến bạn', 'status' => 'shipping'],
                            4 => ['label' => 'Đã giao hàng', 'desc' => 'Đơn hàng đã đến trạm giao hàng', 'status' => 'delivered'],
                            5 => ['label' => 'Hoàn thành', 'desc' => 'Đơn hàng đã hoàn tất', 'status' => 'completed'],
                        ];
                    @endphp

                    <div class="relative pl-2 md:pl-0">
                        @if($order->status === 'cancelled')
                             <div class="text-center py-12">
                                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 text-red-500">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </div>
                                <p class="text-gray-500">Tiến độ bị dừng do đơn hàng đã hủy.</p>
                             </div>
                        @else
                            {{-- Vertical Timeline --}}
                            <div class="space-y-0 relative before:hidden md:before:block before:absolute before:left-[19px] before:top-2 before:bottom-2 before:w-0.5 before:bg-gray-100">
                                @foreach($steps as $stepIdx => $step)
                                    @php
                                        $isActive = $stepIdx == $currentStep;
                                        $isPast = $stepIdx < $currentStep;
                                        $timestamp = $order->getStatusTimestamp($step['status']);
                                        
                                        $circleClass = 'bg-white border-2 border-gray-200 text-gray-300'; // Default
                                        if ($isActive) $circleClass = 'bg-blue-600 border-blue-600 text-white shadow-lg shadow-blue-200 ring-4 ring-blue-50 scale-110';
                                        if ($isPast) $circleClass = 'bg-green-500 border-green-500 text-white';
                                    @endphp

                                    <div class="relative flex gap-6 pb-8 last:pb-0 group">
                                        {{-- Line connector for mobile --}}
                                        <div class="absolute left-[19px] top-8 bottom-0 w-0.5 bg-gray-100 md:hidden last:hidden"></div>

                                        {{-- Icon Marker --}}
                                        <div class="relative flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center z-10 transition-all duration-300 {{ $circleClass }}">
                                            @if($isPast || $isActive && $stepIdx == 5)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            @elseif($isActive)
                                                <div class="w-3 h-3 bg-white rounded-full animate-pulse"></div>
                                            @else
                                                <span class="text-xs font-bold">{{ $stepIdx }}</span>
                                            @endif
                                        </div>
                                        
                                        {{-- Content --}}
                                        <div class="flex-1 pt-1">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-1">
                                                <h3 class="text-base font-bold {{ $isActive ? 'text-blue-700' : ($isPast ? 'text-green-700' : 'text-gray-900') }}">
                                                    {{ $step['label'] }}
                                                </h3>
                                                @if($timestamp || $isActive || $isPast)
                                                    <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full whitespace-nowrap">
                                                        {{ $timestamp ? $timestamp->format('H:i d/m/Y') : ($isPast ? 'Đã hoàn thành' : '---') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. ORDER PRODUCTS SECTION --}}
        <div class="card overflow-hidden">
            {{-- Shop Header --}}
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">Mall</span>
                    <span class="font-bold text-gray-900">NextTech Official Store</span>
                </div>
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 border border-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg> 
                        Chat
                    </button>
                    <a href="{{ route('home') }}" class="px-3 py-1.5 border border-gray-300 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Xem Shop
                    </a>
                </div>
            </div>

            {{-- Product List --}}
            <div class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <div class="p-6 hover:bg-gray-50/50 transition-colors duration-200">
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                            {{-- Image --}}
                            <div class="relative w-20 h-20 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
                                @if($item->product && $item->product->main_image)
                                    <img src="{{ asset('storage/' . $item->product->main_image) }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $item->product_name }}</h3>
                                <div class="flex flex-wrap gap-4 text-sm text-gray-500">
                                    <span class="bg-gray-100 px-2 py-0.5 rounded text-xs font-medium">
                                        {{ $item->product->category->name ?? 'Sản phẩm' }}
                                    </span>
                                    <span>x{{ $item->quantity }}</span>
                                </div>
                            </div>

                            {{-- Price --}}
                            <div class="text-right">
                                <span class="block text-gray-400 text-sm line-through decoration-gray-300">
                                    {{ number_format($item->price * 1.2, 0, ',', '.') }}₫
                                </span>
                                <span class="block text-red-600 font-bold text-lg">
                                    {{ number_format($item->price, 0, ',', '.') }}₫
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Order Summary --}}
            <div class="bg-gray-50/50 p-6 md:p-8 border-t border-gray-100">
                 <div class="max-w-lg ml-auto space-y-4">
                    <div class="flex justify-between items-center text-gray-600">
                        <span>Tổng tiền hàng</span>
                        <span class="font-medium">{{ number_format($order->subtotal, 0, ',', '.') }}₫</span>
                    </div>
                    <div class="flex justify-between items-center text-gray-600">
                        <span>Phí vận chuyển</span>
                        <span class="font-medium text-green-600">
                             @if($order->shipping_cost > 0)
                                +{{ number_format($order->shipping_cost, 0, ',', '.') }}₫
                            @else
                                Miễn phí
                            @endif
                        </span>
                    </div>
                    @if($order->discount > 0)
                        <div class="flex justify-between items-center text-gray-600">
                            <span>Voucher giảm giá</span>
                            <span class="font-medium text-blue-600">-{{ number_format($order->discount, 0, ',', '.') }}₫</span>
                        </div>
                    @endif
                    
                    <div class="border-t border-gray-200 my-4"></div>
                    
                    <div class="flex justify-between items-end">
                        <span class="text-lg font-bold text-gray-900">Tổng thanh toán</span>
                        <div class="text-right">
                            <span class="text-2xl font-bold text-red-600 block leading-none mb-1">{{ number_format($order->total, 0, ',', '.') }}₫</span>
                            <span class="text-xs text-gray-500">(Đã bao gồm VAT)</span>
                        </div>
                    </div>
                 </div>
            </div>

            {{-- Footer Actions --}}
            <div class="p-6 md:p-8 bg-white border-t border-gray-100 flex flex-col items-end gap-6">
                {{-- Payment Warning --}}
                <div class="w-full bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-4">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="flex-1">
                        @if($order->payment_status === 'paid')
                            <p class="text-blue-900 font-medium">Đơn hàng đã được thanh toán thành công.</p>
                            <p class="text-blue-700 text-sm mt-1">Phương thức: {{ strtoupper($order->payment_method) }}. Thời gian: {{ $order->paid_at ? $order->paid_at->format('H:i d/m/Y') : 'N/A' }}</p>
                            @if(str_contains($order->notes ?? '', 'Admin đã xác nhận nhận tiền COD'))
                                <p class="text-green-700 text-sm mt-1">✅ Admin đã xác nhận nhận tiền.</p>
                            @elseif($order->payment_method === 'cod')
                                <p class="text-yellow-700 text-sm mt-1">⏳ Đang chờ admin xác nhận nhận tiền.</p>
                            @endif
                        @elseif($order->payment_method === 'cod')
                            <p class="text-blue-900 font-medium">Thanh toán khi nhận hàng (COD)</p>
                            <p class="text-blue-700 text-sm mt-1">Vui lòng chuẩn bị <span class="font-bold">{{ number_format($order->total, 0, ',', '.') }}₫</span> tiền mặt khi nhận hàng.</p>
                            @if(str_contains($order->notes ?? '', 'Admin đã xác nhận nhận tiền COD'))
                                <p class="text-green-700 text-sm mt-1">✅ Admin đã xác nhận nhận tiền.</p>
                            @endif
                        @else
                             <p class="text-blue-900 font-medium">Đơn hàng chưa được thanh toán</p>
                             <p class="text-blue-700 text-sm mt-1">Vui lòng hoàn tất thanh toán để chúng tôi xử lý đơn hàng sớm nhất.</p>
                        @endif
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-wrap items-center justify-end gap-4 w-full">
                    <a href="{{ route('orders.index') }}" class="mr-auto text-gray-500 hover:text-blue-600 font-medium transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Quay lại danh sách
                    </a>
                    
                    @if(in_array($order->status, ['pending', 'processing']) && $order->payment_status !== 'paid')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline">
                             @csrf
                             @method('PUT')
                             <button onclick="return confirm('Bạn chắc chắn muốn hủy?')" class="px-6 py-3 rounded-full border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                                 Hủy đơn hàng
                             </button>
                        </form>
                    @endif

                    @if($order->status === 'delivered')
                        @if($order->payment_method === 'cod' && $order->payment_status === 'pending' && !str_contains($order->notes ?? '', 'Admin đã xác nhận'))
                            <form action="{{ route('orders.confirm-payment', $order) }}" method="POST" class="inline mr-3">
                                @csrf
                                @method('PUT')
                                <button onclick="return confirm('Bạn xác nhận đã thanh toán tiền cho đơn hàng này?')" 
                                        class="px-6 py-3 rounded-full bg-green-600 hover:bg-green-700 text-white font-medium shadow-lg shadow-green-200 border-none transition-colors">
                                    💰 Xác nhận đã thanh toán
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('orders.confirm-receipt', $order) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <button onclick="return confirm('Bạn xác nhận đã nhận hàng?')" 
                                    class="btn-primary shadow-lg shadow-blue-200">
                                📦 Xác nhận đã nhận hàng
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'completed')
                         <button class="btn-primary shadow-lg shadow-blue-200">Mua lại</button>
                    @endif
                    
                    {{-- Payment Actions --}}
                    @if($order->payment_method == 'momo' && $order->payment_status == 'pending' && $order->status != 'cancelled')
                        <button onclick="openMoMoModal()" class="btn-primary bg-pink-600 hover:bg-pink-700 shadow-lg shadow-pink-200 border-none ring-2 ring-pink-100">
                            Thanh toán qua MoMo
                        </button>
                    @endif
                     @if($order->payment_method == 'vnpay' && $order->payment_status == 'pending' && $order->status != 'cancelled')
                         <a href="{{ route('order.place', ['retry' => $order->id]) }}" class="btn-primary shadow-lg shadow-blue-200">
                             Thanh toán lại (VNPAY)
                         </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MoMo Payment Modal --}}
@if($order->payment_method == 'momo' && $order->payment_status == 'pending')
<div id="momoModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeMoMoModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-pink-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Thanh toán MoMo</h3>
                        <div class="mt-4 space-y-3">
                            <form action="{{ route('momo.payment', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_type" value="qr">
                                <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-pink-500 hover:bg-pink-50 flex items-center gap-4 transition-all group">
                                    <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center text-pink-600 group-hover:scale-110 transition-transform"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg></div>
                                    <div class="text-left">
                                        <p class="font-bold text-gray-900">Quét mã QR</p>
                                        <p class="text-sm text-gray-500">Sử dụng app MoMo để quét</p>
                                    </div>
                                </button>
                            </form>
                             <form action="{{ route('momo.payment', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="payment_type" value="atm">
                                <button class="w-full p-4 border border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 flex items-center gap-4 transition-all group">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg></div>
                                    <div class="text-left">
                                        <p class="font-bold text-gray-900">Thẻ ATM nội địa</p>
                                        <p class="text-sm text-gray-500">Qua cổng Napas</p>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" class="w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeMoMoModal()">
                    Đóng lại
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    function openMoMoModal() { document.getElementById('momoModal').classList.remove('hidden'); }
    function closeMoMoModal() { document.getElementById('momoModal').classList.add('hidden'); }
    @if(session('auto_open_momo')) setTimeout(openMoMoModal, 500); @endif
</script>
@endif

@endsection
