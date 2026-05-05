<a href="{{ route('products.show', $product->slug) }}" class="product-card group flex flex-col h-full">
    <!-- Image Container -->
    <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 rounded-t-xl" style="aspect-ratio: 1/1;">
        @if($product->main_image)
            <img src="{{ asset('storage/' . $product->main_image) }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-full object-contain p-4 group-hover:scale-110 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                </svg>
            </div>
        @endif
        
        <!-- Badges - Top Left -->
        <div class="absolute top-3 left-3 flex flex-col gap-2 z-10">
            @if($product->is_new)
                <span class="badge-new inline-flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    MỚI
                </span>
            @endif
            @if($product->discount_percent > 0)
                <span class="badge-discount">
                    -{{ $product->discount_percent }}%
                </span>
            @endif
        </div>
        
        <!-- Wishlist Button - Top Right -->
        <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10 flex items-center gap-2">
            <!-- Compare Button -->
            <button
                type="button"
                onclick="event.preventDefault(); event.stopPropagation(); if (window.nexttechCompare) { window.nexttechCompare.toggleById({{ $product->id }}); }"
                class="compare-toggle-btn bg-white/90 backdrop-blur-sm p-2.5 rounded-full shadow-lg border border-gray-200 text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 transform hover:scale-110"
                data-nexttech-compare-toggle="{{ $product->id }}"
                aria-label="So sánh"
                title="So sánh"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </button>

            @auth
                @php
                    $isInWishlist = \App\Models\Wishlist::where('user_id', auth()->id())
                        ->where('product_id', $product->id)
                        ->exists();
                @endphp
                <button onclick="event.preventDefault(); toggleWishlist({{ $product->id }}, this)" 
                        class="bg-white/90 backdrop-blur-sm p-2.5 rounded-full shadow-lg hover:bg-red-500 hover:text-white transition-all duration-300 transform hover:scale-110 wishlist-btn {{ $isInWishlist ? 'text-red-500' : 'text-gray-600' }}"
                        data-product-id="{{ $product->id }}">
                    <svg class="w-5 h-5" fill="{{ $isInWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
            @endauth
        </div>
    </div>
    
    <!-- Content -->
    <div class="p-4 flex flex-col flex-grow">
        <!-- Brand -->
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">
                {{ $product->brand->name }}
            </span>
            @if($product->review_count > 0)
                <div class="flex items-center gap-1">
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-xs font-medium text-gray-700">{{ number_format($product->average_rating, 1) }}</span>
                </div>
            @endif
        </div>
        
        <!-- Product Name -->
        <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors min-h-[2.5rem]">
            {{ $product->name }}
        </h3>
        
        <!-- Specs Highlights -->
        <div class="text-xs text-gray-600 space-y-1 mb-3 flex-grow">
            @if($product->cpu)
                <div class="flex items-start gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                    <span class="line-clamp-1">{{ $product->cpu }}</span>
                </div>
            @endif
            @if($product->ram)
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                    <span>{{ $product->ram }} • {{ $product->storage }}</span>
                </div>
            @endif
        </div>
        
        <!-- Stock Status -->
        <div class="mb-3">
            @if($product->stock > 0)
                <span class="badge-stock bg-green-50 text-green-700 border border-green-200">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                    Còn hàng
                </span>
            @else
                <span class="badge-stock bg-red-50 text-red-700 border border-red-200">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                    Hết hàng
                </span>
            @endif
        </div>
        
        <!-- Price Section -->
        <div class="mt-auto pt-3 border-t border-gray-100">
            @if($product->sale_price)
                <div class="flex items-baseline justify-between">
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-red-600">
                            {{ number_format($product->sale_price, 0, ',', '.') }}₫
                        </span>
                        <span class="text-xs text-gray-400 line-through">
                            {{ number_format($product->price, 0, ',', '.') }}₫
                        </span>
                    </div>
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded">
                        Tiết kiệm {{ number_format($product->price - $product->sale_price, 0, ',', '.') }}₫
                    </span>
                </div>
            @else
                <span class="text-xl font-bold text-gray-900">
                    {{ number_format($product->price, 0, ',', '.') }}₫
                </span>
            @endif
        </div>
    </div>
</a>

@push('scripts')
<script>
function toggleWishlist(productId, button) {
    fetch(`/wishlist/toggle/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Toggle the fill state of the heart icon
            const svg = button.querySelector('svg');
            if(data.action === 'added') {
                svg.setAttribute('fill', 'currentColor');
                button.classList.add('text-red-500');
                showToast('Đã thêm vào danh sách yêu thích!', 'success');
            } else {
                svg.setAttribute('fill', 'none');
                button.classList.remove('text-red-500');
                showToast('Đã xóa khỏi danh sách yêu thích!', 'info');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
    });
}
</script>
@endpush

