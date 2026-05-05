@extends('layouts.app')

@section('title', 'Voucher của tôi')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">🎟️ Voucher của tôi</h1>
        <p class="text-gray-600">Quản lý các voucher giảm giá của bạn</p>
    </div>

    {{-- Active Vouchers --}}
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            <span class="text-green-500">✓</span> Voucher khả dụng
            <span class="text-sm font-normal text-gray-500">({{ $activeVouchers->count() }})</span>
        </h2>

        @if($activeVouchers->isEmpty())
            <div class="bg-gray-50 rounded-2xl p-12 text-center">
                <svg class="w-20 h-20 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                </svg>
                <p class="text-gray-500 text-lg mb-2">Bạn chưa có voucher nào</p>
                <p class="text-gray-400 text-sm">Hãy tham gia <a href="{{ route('lucky-wheel') }}" class="text-blue-600 hover:underline">Vòng quay may mắn</a> để nhận voucher!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($activeVouchers as $voucher)
                    <div class="relative bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105">
                        {{-- Voucher Type Badge --}}
                        <div class="absolute top-4 right-4">
                            @if($voucher->type === 'percentage')
                                <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded-full">
                                    {{ $voucher->value }}% OFF
                                </span>
                            @elseif($voucher->type === 'fixed')
                                <span class="bg-green-400 text-green-900 text-xs font-bold px-2 py-1 rounded-full">
                                    -{{ number_format($voucher->value) }}₫
                                </span>
                            @endif
                        </div>

                        {{-- Voucher Name --}}
                        <h3 class="text-xl font-bold mb-2 pr-20">{{ $voucher->name }}</h3>
                        
                        {{-- Description --}}
                        @if($voucher->description)
                            <p class="text-blue-100 text-sm mb-4">{{ $voucher->description }}</p>
                        @endif

                        {{-- Voucher Code --}}
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3 mb-4">
                            <p class="text-xs text-blue-100 mb-1">Mã voucher</p>
                            <div class="flex items-center justify-between">
                                <code class="text-lg font-mono font-bold">{{ $voucher->code }}</code>
                                <button onclick="copyCode('{{ $voucher->code }}')" 
                                        class="text-white hover:text-yellow-300 transition-colors"
                                        title="Sao chép mã">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="space-y-2 text-sm">
                            @if($voucher->min_order_value > 0)
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Đơn tối thiểu: {{ number_format($voucher->min_order_value) }}₫</span>
                                </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                <span>Hết hạn: {{ $voucher->end_date->format('d/m/Y') }}</span>
                            </div>
                        </div>

                        {{-- Use Button --}}
                        <a href="{{ route('products.index') }}" 
                           class="mt-4 block w-full bg-white text-blue-600 text-center font-bold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors">
                            Mua sắm ngay
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Expired Vouchers --}}
    @if($expiredVouchers->isNotEmpty())
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <span class="text-gray-400">⊗</span> Voucher đã hết hạn
                <span class="text-sm font-normal text-gray-500">({{ $expiredVouchers->count() }})</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($expiredVouchers as $voucher)
                    <div class="relative bg-gray-100 rounded-2xl p-6 opacity-60">
                        {{-- Expired Badge --}}
                        <div class="absolute top-4 right-4">
                            <span class="bg-gray-400 text-white text-xs font-bold px-2 py-1 rounded-full">
                                Hết hạn
                            </span>
                        </div>

                        {{-- Voucher Name --}}
                        <h3 class="text-xl font-bold text-gray-700 mb-2 pr-20">{{ $voucher->name }}</h3>
                        
                        {{-- Voucher Code --}}
                        <div class="bg-gray-200 rounded-lg p-3 mb-4">
                            <p class="text-xs text-gray-500 mb-1">Mã voucher</p>
                            <code class="text-lg font-mono font-bold text-gray-600">{{ $voucher->code }}</code>
                        </div>

                        {{-- Expiry Date --}}
                        <div class="text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                <span>Đã hết hạn: {{ $voucher->end_date->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
        toast.textContent = '✓ Đã sao chép mã: ' + code;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 2000);
    });
}
</script>
@endsection
