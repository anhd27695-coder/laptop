@extends('layouts.app')

@section('title', 'Thanh toán - NextTech')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="section-container py-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Thanh toán</h1>
                <p class="text-gray-600">Vui lòng kiểm tra thông tin và hoàn tất đơn hàng</p>
            </div>

            {{-- Inventory Hold Countdown --}}
            @if(!empty($reservationExpiresAt))
                <div id="reservationBanner"
                     class="mb-6 bg-blue-50 border border-blue-200 text-blue-900 px-4 py-3 rounded-lg flex items-start gap-3"
                     data-expires-at="{{ $reservationExpiresAt }}">
                    <svg class="w-5 h-5 mt-0.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="font-semibold">Hệ thống đang giữ hàng cho bạn.</p>
                        <p class="text-sm text-blue-800">
                            Thời gian còn lại:
                            <span class="font-bold" id="reservationCountdown">--:--</span>
                            <span class="ml-2 text-xs text-blue-700" id="reservationHint">(hết hạn sẽ tự trả hàng)</span>
                        </p>
                    </div>
                </div>
            @endif

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('order.place') }}" method="POST" id="checkoutForm">
                @csrf
                <input type="hidden" name="shipping_fee" id="shippingFeeInput" value="{{ $shipping }}">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- Checkout Form -->
                    <div class="lg:col-span-2 space-y-6">
                        
                        <!-- Customer Information -->
                        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Thông tin người nhận</h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên *</label>
                                    <input type="text" 
                                           name="customer_name" 
                                           value="{{ old('customer_name', auth()->user()->name) }}" 
                                           class="input-field @error('customer_name') border-red-500 @enderror"
                                           required>
                                    @error('customer_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                        <input type="email" 
                                               name="customer_email" 
                                               value="{{ old('customer_email', auth()->user()->email) }}" 
                                               class="input-field @error('customer_email') border-red-500 @enderror"
                                               required>
                                        @error('customer_email')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại *</label>
                                        <input type="text" 
                                               name="customer_phone" 
                                               value="{{ old('customer_phone', auth()->user()->phone) }}" 
                                               class="input-field @error('customer_phone') border-red-500 @enderror"
                                               required>
                                        @error('customer_phone')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="relative">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ giao hàng (Tự động gợi ý) *</label>
                                    <div class="relative">
                                        <input type="text" 
                                               id="shippingAddressInput"
                                               name="shipping_address" 
                                               class="input-field @error('shipping_address') border-red-500 @enderror pr-10"
                                               value="{{ old('shipping_address', auth()->user()->address) }}"
                                               placeholder="Nhập số nhà, tên đường..."
                                               required
                                               autocomplete="off">
                                        <div id="addressSpinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                                            <svg class="animate-spin h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    {{-- Suggestions Dropdown --}}
                                    <div id="addressSuggestions" class="hidden absolute z-50 w-full bg-white mt-1 rounded-xl shadow-lg border border-gray-100 max-h-60 overflow-y-auto">
                                        {{-- Items will be injected here --}}
                                    </div>

                                    @error('shipping_address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Thành phố (Tự động điền) *</label>
                                    <input type="text" 
                                           id="shippingCityInput"
                                           name="shipping_city" 
                                           value="{{ old('shipping_city', auth()->user()->city) }}" 
                                           class="input-field bg-gray-50 @error('shipping_city') border-red-500 @enderror"
                                           required
                                           readonly>
                                    @error('shipping_city')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                {{-- Shipping Info Display --}}
                                <div id="shippingInfoBox" class="hidden bg-blue-50 rounded-xl p-4 border border-blue-100">
                                    <div class="flex items-start gap-3">
                                        <svg class="w-6 h-6 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <div>
                                            <p class="font-bold text-blue-900">Thông tin vận chuyển</p>
                                            <p class="text-sm text-blue-800 mt-1">Khoảng cách: <span id="distDisplay">...</span></p>
                                            <p class="text-sm text-blue-800">Thời gian dự kiến: <span id="timeDisplay">...</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Phương thức thanh toán</h2>
                            
                            <div class="space-y-3">
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 transition-colors">
                                    <input type="radio" 
                                           name="payment_method" 
                                           value="cod" 
                                           {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500"
                                           onchange="hideMoMoOptions()">
                                    <div class="ml-3">
                                        <p class="font-medium text-gray-900">Thanh toán khi nhận hàng (COD)</p>
                                        <p class="text-sm text-gray-500">Thanh toán bằng tiền mặt khi nhận hàng</p>
                                    </div>
                                </label>

                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 transition-colors">
                                    <input type="radio" 
                                           name="payment_method" 
                                           value="vnpay" 
                                           {{ old('payment_method') == 'vnpay' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500"
                                           onchange="hideMoMoOptions()">
                                    <div class="ml-3">
                                        <div class="flex items-center gap-2">
                                            <p class="font-medium text-gray-900">Thanh toán VNPAY</p>
                                            <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Logo-VNPAY-QR-1.png" alt="VNPAY" class="h-6 object-contain">
                                        </div>
                                        <p class="text-sm text-gray-500">Thanh toán an toàn qua cổng VNPAY (ATM/QR/Ví)</p>
                                    </div>
                                </label>

                                <div>
                                    <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 transition-colors">
                                        <input type="radio" 
                                               name="payment_method" 
                                               value="momo" 
                                               {{ old('payment_method') == 'momo' ? 'checked' : '' }}
                                               class="text-blue-600 focus:ring-blue-500"
                                               onchange="showMoMoOptions()">
                                        <div class="ml-3">
                                            <p class="font-medium text-gray-900">Ví MoMo</p>
                                            <p class="text-sm text-gray-500">Thanh toán qua ví điện tử MoMo</p>
                                        </div>
                                    </label>

                                    {{-- MoMo Payment Type Options --}}
                                    <div id="momoOptions" class="hidden mt-3 ml-4 pl-4 border-l-2 border-pink-200 space-y-2">
                                        <p class="text-sm font-medium text-gray-700 mb-3">Chọn phương thức thanh toán MoMo:</p>
                                        
                                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-pink-50 hover:border-pink-300 transition-all">
                                            <input type="radio" 
                                                   name="momo_type" 
                                                   value="qr" 
                                                   checked
                                                   class="text-pink-600 focus:ring-pink-500">
                                            <div class="ml-3 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                </svg>
                                                <span class="text-sm font-medium text-gray-900">Quét mã QR</span>
                                            </div>
                                        </label>

                                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition-all">
                                            <input type="radio" 
                                                   name="momo_type" 
                                                   value="atm"
                                                   class="text-blue-600 focus:ring-blue-500">
                                            <div class="ml-3 flex items-center gap-2">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                                </svg>
                                                <span class="text-sm font-medium text-gray-900">Thẻ ATM nội địa</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('payment_method')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Order Notes -->
                        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Ghi chú đơn hàng</h2>
                            <textarea name="notes" 
                                      rows="4" 
                                      class="input-field"
                                      placeholder="Ghi chú về đơn hàng...">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-6">
                            <h2 class="text-lg font-bold text-gray-900 mb-6">Đơn hàng của bạn</h2>
                            
                            <!-- Products -->
                            <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">
                                @foreach($cartItems as $item)
                                    <div class="flex gap-3">
                                        @if($item->product->main_image)
                                            <img src="{{ asset('storage/' . $item->product->main_image) }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-gray-100 rounded-lg"></div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 line-clamp-2">
                                            {{ $item->product->name }}
                                            @if($item->flash_price !== null)
                                                <span class="ml-1 inline-block bg-red-500 text-white text-xs px-1 rounded">Flash Sale</span>
                                            @endif
                                        </p>
                                            <p class="text-sm text-gray-500">SL: {{ $item->quantity }}</p>
                                            @php $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price; @endphp
                                            <p class="text-sm font-semibold text-blue-600">
                                                {{ number_format($item->quantity * $unit, 0, ',', '.') }}₫
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Voucher Section --}}
                            <div class="pt-4 border-t border-gray-200">
                                @if(isset($voucher) && $voucher)
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span class="text-sm font-medium text-green-800">Mã giảm giá</span>
                                            </div>
                                            <button type="button" onclick="removeVoucher()" class="text-xs text-red-600 hover:text-red-800">Xóa</button>
                                        </div>
                                        <code class="text-sm font-bold text-green-700">{{ $voucher->code }}</code>
                                        <p class="text-xs text-green-600 mt-1">{{ $voucher->name }}</p>
                                    </div>
                                @else
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Mã giảm giá</label>
                                        <div class="flex gap-2">
                                            <input type="text" id="voucherCodeInput" class="input-field flex-1 uppercase" placeholder="Nhập mã">
                                            <button type="button" onclick="applyVoucher()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                                Áp dụng
                                            </button>
                                        </div>
                                        <div id="voucherMessage" class="mt-2 text-sm"></div>
                                    </div>
                                @endif
                            </div>

                            <!-- Totals -->
                            <div class="space-y-3 pt-4 border-t border-gray-200">
                                <div class="flex justify-between text-gray-600">
                                    <span>Tạm tính</span>
                                    <span class="font-semibold" id="subtotalDisplay" data-value="{{ $subtotal }}">{{ number_format($subtotal, 0, ',', '.') }}₫</span>
                                </div>
                                <div class="flex justify-between text-gray-600">
                                    <span>Phí vận chuyển</span>
                                    <span class="font-semibold" id="shippingMethodDisplay">
                                        @if($shipping > 0)
                                            {{ number_format($shipping, 0, ',', '.') }}₫
                                        @else
                                            <span class="text-green-600">Miễn phí (Tạm tính)</span>
                                        @endif
                                    </span>
                                </div>
                                @if(isset($discount) && $discount > 0)
                                    <div class="flex justify-between text-green-600">
                                        <span>Giảm giá</span>
                                        <span class="font-semibold" id="discountDisplay" data-value="{{ $discount }}">-{{ number_format($discount, 0, ',', '.') }}₫</span>
                                    </div>
                                @endif
                                @if(isset($comboDiscount) && $comboDiscount > 0)
                                    <div class="flex justify-between text-green-600">
                                        <span>Giảm giá combo (Laptop + Phụ kiện)</span>
                                        <span class="font-semibold" id="comboDiscountDisplay" data-value="{{ $comboDiscount }}">-{{ number_format($comboDiscount, 0, ',', '.') }}₫</span>
                                    </div>
                                @endif
                                <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                                    <span class="text-lg font-bold text-gray-900">Tổng cộng</span>
                                    <span class="text-2xl font-bold text-blue-600" id="totalDisplay">{{ number_format($total, 0, ',', '.') }}₫</span>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" form="checkoutForm" id="submitBtn" class="w-full btn-primary mt-6">
                                Đặt hàng
                            </button>
                            
                            <a href="{{ route('cart.index') }}" class="block w-full text-center btn-secondary mt-3">
                                Quay lại giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script id="checkoutConfig" type="application/json">
{!! json_encode([
    'subtotal' => (float) $subtotal,
    'discount' => (float) ($discount ?? 0),
    'comboDiscount' => (float) ($comboDiscount ?? 0),
    'shipping' => (float) ($shipping ?? 0),
    'cartWeight' => (int) ($cartItems->sum('quantity') * 2000),
    'csrf' => csrf_token(),
    'refreshReservationUrl' => route('checkout.reservation.refresh'),
    'applyVoucherUrl' => route('checkout.apply-voucher'),
    'removeVoucherUrl' => route('checkout.remove-voucher'),
], JSON_UNESCAPED_UNICODE) !!}
</script>
<script>
// --- Variables ---
const checkoutConfigEl = document.getElementById('checkoutConfig');
const checkoutConfig = checkoutConfigEl ? JSON.parse(checkoutConfigEl.textContent || '{}') : {};
const subtotal = Number(checkoutConfig.subtotal || 0);
const discount = Number(checkoutConfig.discount || 0);
const comboDiscount = Number(checkoutConfig.comboDiscount || 0);
let shippingFee = Number(checkoutConfig.shipping || 0);
const csrfToken = String(checkoutConfig.csrf || '');
const cartWeight = Number(checkoutConfig.cartWeight || 0);
const refreshReservationUrl = String(checkoutConfig.refreshReservationUrl || '/checkout/reservation/refresh');
const applyVoucherUrl = String(checkoutConfig.applyVoucherUrl || '/checkout/apply-voucher');
const removeVoucherUrl = String(checkoutConfig.removeVoucherUrl || '/checkout/remove-voucher');

const els = {
    addrInput: document.getElementById('shippingAddressInput'),
    cityInput: document.getElementById('shippingCityInput'),
    spinner: document.getElementById('addressSpinner'),
    suggestions: document.getElementById('addressSuggestions'),
    shippingFeeInput: document.getElementById('shippingFeeInput'),
    calcInfoBox: document.getElementById('shippingInfoBox'),
    distDisplay: document.getElementById('distDisplay'),
    timeDisplay: document.getElementById('timeDisplay'),
    shippingDisplay: document.getElementById('shippingMethodDisplay'),
    totalDisplay: document.getElementById('totalDisplay'),
    submitBtn: document.getElementById('submitBtn'),
    momoOptions: document.getElementById('momoOptions')
};

// --- Reservation countdown ---
(function initReservationCountdown() {
    const banner = document.getElementById('reservationBanner');
    if (!banner) return;

    const countdownEl = document.getElementById('reservationCountdown');
    const hintEl = document.getElementById('reservationHint');
    const expiresAtIso = banner.getAttribute('data-expires-at');
    if (!expiresAtIso) return;

    let expiresAt = new Date(expiresAtIso);
    if (Number.isNaN(expiresAt.getTime())) return;
    let expired = false;

    function pad(n) { return String(n).padStart(2, '0'); }

    function tick() {
        if (expired) return;
        const msLeft = expiresAt.getTime() - Date.now();
        if (msLeft <= 0) {
            countdownEl.textContent = '00:00';
            hintEl.textContent = '(đã hết hạn, đang tải lại...)';
            els.submitBtn.disabled = true;
            els.submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            expired = true;
            setTimeout(() => window.location.reload(), 800);
            return;
        }

        const totalSeconds = Math.floor(msLeft / 1000);
        const mm = Math.floor(totalSeconds / 60);
        const ss = totalSeconds % 60;
        countdownEl.textContent = `${pad(mm)}:${pad(ss)}`;
    }

    tick();
    setInterval(tick, 1000);

    function refreshReservationTtl() {
        if (expired) return;
        fetch(refreshReservationUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success || !data.expires_at) return;
            const nextExpires = new Date(data.expires_at);
            if (!Number.isNaN(nextExpires.getTime())) {
                expiresAt = nextExpires;
                banner.setAttribute('data-expires-at', data.expires_at);
            }
        })
        .catch(() => {
            // silently ignore intermittent network errors
        });
    }

    // Keep reservation alive while user is on checkout page
    setInterval(refreshReservationTtl, 45000);
    document.addEventListener('visibilitychange', function() {
        if (document.visibilityState === 'visible') {
            refreshReservationTtl();
        }
    });
})();

// --- Autocomplete Logic ---
let debounceTimer;

els.addrInput.addEventListener('input', function() {
    const query = this.value;
    
    // Reset if empty
    if (query.length < 3) {
        els.suggestions.classList.add('hidden');
        return;
    }

    // Debounce
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        fetchSuggestions(query);
    }, 300);
});

function fetchSuggestions(query) {
    els.spinner.classList.remove('hidden');
    
    fetch(`/api/shipping/autocomplete?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            els.spinner.classList.add('hidden');
            if (data.success && data.suggestions.length > 0) {
                renderSuggestions(data.suggestions);
            } else {
                els.suggestions.classList.add('hidden');
            }
        })
        .catch(err => {
            console.error(err);
            els.spinner.classList.add('hidden');
        });
}

function renderSuggestions(items) {
    els.suggestions.innerHTML = '';
    els.suggestions.classList.remove('hidden');
    
    items.forEach(item => {
        const div = document.createElement('div');
        div.className = 'p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-0 text-sm text-gray-700';
        div.textContent = item.display_name;
        
        div.addEventListener('click', () => {
             selectAddress(item);
        });
        
        els.suggestions.appendChild(div);
    });
}

function selectAddress(item) {
    // Fill inputs
    els.addrInput.value = item.display_name;
    
    // Try to extract city from address address details
    let city = item.address.city || item.address.town || item.address.state || 'Việt Nam';
    els.cityInput.value = city;
    
    // Hide suggestions
    els.suggestions.classList.add('hidden');
    
    // Trigger calculation
    calculateShipping(item.display_name);
}

// Close suggestions when clicking outside
document.addEventListener('click', function(e) {
    if (!els.addrInput.contains(e.target) && !els.suggestions.contains(e.target)) {
        els.suggestions.classList.add('hidden');
    }
});

// --- Shipping Calculation Logic ---
function calculateShipping(toAddress) {
    // Show calculating state
    els.shippingDisplay.innerHTML = '<span class="text-blue-600 animate-pulse">Đang tính phí...</span>';
    els.submitBtn.disabled = true;
    els.submitBtn.classList.add('opacity-50', 'cursor-not-allowed');

    fetch('/api/shipping/calculate-distance-fee', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            to_address: toAddress,
            // Calculate approximate weight from cart count * 2000g (simple assumption as per instruction)
            weight: cartWeight
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            updateShippingUI(data.data);
        } else {
            console.error('Shipping error', data);
            // Fallback default
            updateShippingUI({ total_fee: 50000, distance_km: 0, delivery_time_text: 'Không xác định' }, true);
        }
    })
    .catch(err => {
        console.error(err);
        // Fallback default error
         updateShippingUI({ total_fee: 50000, distance_km: 0, delivery_time_text: 'Không xác định' }, true);
    })
    .finally(() => {
        els.submitBtn.disabled = false;
        els.submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    });
}

function updateShippingUI(data, isError = false) {
    shippingFee = data.total_fee;
    
    // Show Info Box
    els.calcInfoBox.classList.remove('hidden');
    els.distDisplay.textContent = data.distance_km + ' km';
    els.timeDisplay.textContent = data.delivery_time_text;
    
    // Update Hidden Input
    els.shippingFeeInput.value = shippingFee;
    
    // Update Text Displays
    els.shippingDisplay.textContent = new Intl.NumberFormat('vi-VN').format(shippingFee) + '₫';
    
    if (isError) {
         els.shippingDisplay.innerHTML += ' <span class="text-xs text-red-500">(Mặc định)</span>';
    }

    // Update Total
    const total = subtotal + shippingFee - discount - comboDiscount;
    els.totalDisplay.textContent = new Intl.NumberFormat('vi-VN').format(total) + '₫';
}


// --- Payment Methods UI ---
function showMoMoOptions() {
    els.momoOptions.classList.remove('hidden');
}

function hideMoMoOptions() {
    els.momoOptions.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const momoRadio = document.querySelector('input[name="payment_method"][value="momo"]');
    if (momoRadio && momoRadio.checked) {
        showMoMoOptions();
    }
});

// --- Voucher Logic (Keep existing) ---
function applyVoucher() {
    const voucherCode = document.getElementById('voucherCodeInput').value.trim();
    const messageDiv = document.getElementById('voucherMessage');
    
    if (!voucherCode) {
        messageDiv.innerHTML = '<span class="text-red-600">Vui lòng nhập mã voucher</span>';
        return;
    }
    
    messageDiv.innerHTML = '<span class="text-gray-600">Đang kiểm tra...</span>';
    
    fetch(applyVoucherUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ voucher_code: voucherCode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            messageDiv.innerHTML = '<span class="text-red-600">' + data.message + '</span>';
        }
    })
    .catch(error => {
        messageDiv.innerHTML = '<span class="text-red-600">Có lỗi xảy ra.</span>';
    });
}

function removeVoucher() {
    fetch(removeVoucherUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        }
    });
}
</script>
@endpush
