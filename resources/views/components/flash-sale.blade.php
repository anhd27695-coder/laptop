{{-- Flash Sale Section --}}
@php
    $flashSale = $flashSale ?? \App\Models\FlashSale::inProgress()
        ->with(['products' => function ($query) {
            $query->where('is_active', true)
                  ->orderBy('priority', 'desc')
                  ->with('product')
                  ->limit(12);
        }])
        ->first();
    
    // Ensure activeProducts collection is available for accessors
    if ($flashSale) {
        $flashSale->load(['products' => function ($query) {
            $query->where('is_active', true)
                  ->orderBy('priority', 'desc')
                  ->with('product');
        }]);
    }
@endphp

@if($flashSale && $flashSale->products->where('is_active', true)->count() > 0)
<section class="py-16 bg-gradient-to-br from-red-50 via-orange-50 to-yellow-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header Section --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between flex-wrap gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-1">{{ $flashSale->name ?? 'FLASH SALE' }}</h2>
                        <p class="text-gray-600 text-lg">{{ $flashSale->description ?? 'Giảm giá cực sốc - Số lượng có hạn' }}</p>
                    </div>
                </div>

                {{-- Countdown Timer --}}
                <div class="text-right">
                    <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-2">Kết thúc trong:</div>
                    <div class="countdown-timer flex gap-2" data-end-time="{{ $flashSale->end_at->toIso8601String() }}">
                        <div class="bg-red-500 text-white px-4 py-2 rounded-lg text-center min-w-[60px]">
                            <div class="text-xl font-bold" id="days">00</div>
                            <div class="text-xs uppercase">Ngày</div>
                        </div>
                        <div class="bg-red-500 text-white px-4 py-2 rounded-lg text-center min-w-[60px]">
                            <div class="text-xl font-bold" id="hours">00</div>
                            <div class="text-xs uppercase">Giờ</div>
                        </div>
                        <div class="bg-red-500 text-white px-4 py-2 rounded-lg text-center min-w-[60px]">
                            <div class="text-xl font-bold" id="minutes">00</div>
                            <div class="text-xs uppercase">Phút</div>
                        </div>
                        <div class="bg-red-500 text-white px-4 py-2 rounded-lg text-center min-w-[60px]">
                            <div class="text-xl font-bold" id="seconds">00</div>
                            <div class="text-xs uppercase">Giây</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Progress Bar --}}
            <div class="mt-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700">Tiến độ bán hàng</span>
                    <span class="text-sm text-gray-500">{{ $flashSale->total_sales }} sản phẩm đã bán</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gradient-to-r from-red-500 to-orange-500 h-3 rounded-full transition-all duration-1000 ease-out"
                         style="width: {{ $flashSale->progress_percentage }}%"></div>
                </div>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-sm text-gray-600">Doanh thu: <span class="font-semibold text-green-600">{{ number_format($flashSale->total_revenue, 0) }}₫</span></span>
                    <span class="text-sm text-gray-600">Còn {{ $flashSale->remaining_stock }} sản phẩm</span>
                </div>
            </div>
        </div>

        {{-- Banner --}}
        @if($flashSale->banner_image)
        <div class="mb-8">
            <img src="{{ asset('storage/' . $flashSale->banner_image) }}"
                 alt="{{ $flashSale->name }}"
                 class="w-full h-48 object-cover rounded-2xl shadow-lg">
        </div>
        @endif

        {{-- Products Grid --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-gray-900">Sản phẩm Flash Sale</h3>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <span>Xem tất cả</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($flashSale->products->where('is_active', true)->sortByDesc('priority') as $fp)
                    @php
                        $saleActive = $flashSale->isActive();
                        $remaining = $fp->remaining_stock;
                        $canAdd = $saleActive && $remaining > 0;
                    @endphp
                    <div class="group bg-gray-50 rounded-xl p-4 hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-red-200 relative">
                        {{-- Discount Badge --}}
                        <div class="absolute top-2 left-2 z-10 bg-red-500 text-white px-2 py-1 rounded-lg text-xs font-bold">
                            -{{ $fp->discount_percentage }}%
                        </div>

                        {{-- Product Image --}}
                        <div class="aspect-square rounded-lg overflow-hidden bg-white mb-4">
                            @if($fp->product->main_image)
                                <img src="{{ asset('storage/' . $fp->product->main_image) }}"
                                     alt="{{ $fp->product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Product Info --}}
                        <div class="space-y-2">
                            <h4 class="font-semibold text-gray-900 text-sm line-clamp-2 transition-colors">
                                {{ Str::limit($fp->product->name, 60) }}
                            </h4>

                            {{-- Price --}}
                            <div class="flex items-center gap-2">
                                <span class="text-lg font-bold text-red-600">{{ number_format($fp->flash_price, 0) }}₫</span>
                                <span class="text-sm text-gray-500 line-through">{{ number_format($fp->original_price, 0) }}₫</span>
                            </div>

                            {{-- Stock Progress --}}
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs text-gray-600">
                                    <span>Đã bán {{ $fp->sold_quantity }}/{{ $fp->stock_quantity }}</span>
                                    <span>{{ $fp->stock_percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-red-400 to-red-600 h-2 rounded-full transition-all duration-500"
                                         style="width: {{ $fp->stock_percentage }}%"></div>
                                </div>
                            </div>

                            {{-- Status --}}
                            @if($fp->stock_quantity - $fp->sold_quantity <= 5)
                                <div class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-700 text-xs font-medium rounded-full">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Sắp hết hàng</span>
                                </div>
                            @endif
                        </div>

                        {{-- Add to cart or disabled state --}}
                        <div class="mt-4">
                            @if($canAdd)
                                <form action="{{ route('cart.add', $fp->product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="flash_sale_product_id" value="{{ $fp->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M3 3h2l.4 2M7 13h10l4-8H5.4"/>
                                            <path d="M16 15a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        Thêm vào giỏ hàng
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full px-4 py-2 bg-gray-400 text-white text-sm font-medium rounded-lg cursor-not-allowed">
                                    Flash Sale đã kết thúc
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>



        {{-- View All Button --}}
        <div class="flash-sale-footer">
            <a href="{{ route('products.index') }}" class="flash-view-all-btn">
                Xem tất cả Flash Sale
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<style>
.flash-sale-section {
    background: linear-gradient(to bottom, #f9fafb, #ffffff);
    padding: 48px 32px;
    position: relative;
    overflow: hidden;
}

.flash-sale-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ff6b6b' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
}

.flash-sale-container {
    position: relative;
    z-index: 1;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 16px;
}

.flash-sale-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 50%, #ff9f43 100%);
    padding: 1.25rem 1.75rem;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(255, 107, 107, 0.25);
}

.flash-sale-title-wrapper {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.flash-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #ffd93d, #fbbf24);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 217, 61, 0.7);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(255, 217, 61, 0);
    }
}

.flash-sale-title {
    font-size: 2.5rem;
    font-weight: 900;
    color: white;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
}

.flash-sale-subtitle {
    color: rgba(255, 255, 255, 0.9);
    font-size: 1.1rem;
    margin: 0;
}

.countdown-wrapper {
    text-align: right;
}

.countdown-label {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.95rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.countdown-timer {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.countdown-item {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 0.75rem 1rem;
    border-radius: 12px;
    text-align: center;
    min-width: 70px;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.countdown-value {
    display: block;
    font-size: 2rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    font-family: 'Courier New', monospace;
}

.countdown-unit {
    display: block;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.8);
    margin-top: 0.25rem;
    text-transform: uppercase;
}

.countdown-separator {
    color: white;
    font-size: 2rem;
    font-weight: bold;
}

.flash-sale-progress {
    margin-bottom: 2rem;
}

.progress-bar {
    height: 12px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #fbbf24, #f59e0b);
    border-radius: 10px;
    animation: progressAnimation 2s ease-out;
    box-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
}

@keyframes progressAnimation {
    from {
        width: 0;
    }
}

.progress-text {
    display: flex;
    justify-content: space-between;
    font-size: 0.9rem;
    color: white;
    font-weight: 600;
}

.flash-sale-products {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 1024px) {
    .flash-sale-products {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .flash-sale-products {
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .flash-sale-products {
        grid-template-columns: 1fr;
    }
}

.flash-product-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
}

.flash-product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.flash-product-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.flash-discount-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    font-weight: 900;
    font-size: 1.1rem;
    z-index: 10;
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.4);
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

.flash-product-image {
    aspect-ratio: 1;
    overflow: hidden;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
}

.flash-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.flash-product-card:hover .flash-product-image img {
    transform: scale(1.1);
}

.flash-product-placeholder {
    color: #d1d5db;
}

.flash-product-info {
    padding: 1rem;
}

.flash-product-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.4;
    min-height: 2.8rem;
}

.flash-product-price {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.flash-price-new {
    font-size: 1.25rem;
    font-weight: 900;
    color: #ef4444;
}

.flash-price-old {
    font-size: 0.9rem;
    color: #9ca3af;
    text-decoration: line-through;
}

.flash-stock-progress {
    margin-top: 0.75rem;
}

.stock-bar {
    height: 6px;
    background: #e5e7eb;
    border-radius: 3px;
    overflow: hidden;
    margin-bottom: 0.25rem;
}

.stock-fill {
    height: 100%;
    background: linear-gradient(90deg, #ef4444, #f59e0b);
    border-radius: 3px;
}

.stock-text {
    font-size: 0.75rem;
    color: #6b7280;
    font-weight: 600;
}

.flash-sale-footer {
    text-align: center;
}

.flash-view-all-btn {
    display: inline-flex;
    align-items: center;
    padding: 1rem 2.5rem;
    background: white;
    color: #ee5a24;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.flash-view-all-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    background: linear-gradient(135deg, #ff6b6b, #ee5a24);
    color: white;
}

@media (max-width: 768px) {
    .flash-sale-header {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .flash-sale-title {
        font-size: 2rem;
    }
    
    .countdown-wrapper {
        text-align: center;
    }
    
    .countdown-item {
        min-width: 60px;
        padding: 0.5rem 0.75rem;
    }
    
    .countdown-value {
        font-size: 1.5rem;
    }
}
</style>

<script>
// Flash Sale Countdown Timer
document.addEventListener('DOMContentLoaded', function() {
    const countdownTimer = document.querySelector('.countdown-timer');
    if (!countdownTimer) return;
    
    const endTimeString = countdownTimer.getAttribute('data-end-time');
    const endTime = new Date(endTimeString).getTime();
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = endTime - now;
        
        if (distance < 0) {
            document.getElementById('days').textContent = '00';
            document.getElementById('hours').textContent = '00';
            document.getElementById('minutes').textContent = '00';
            document.getElementById('seconds').textContent = '00';
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('days').textContent = String(days).padStart(2, '0');
        document.getElementById('hours').textContent = String(hours).padStart(2, '0');
        document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
        document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
    }
    
    // Update immediately
    updateCountdown();
    
    // Update every second
    setInterval(updateCountdown, 1000);
});
</script>
@endif
