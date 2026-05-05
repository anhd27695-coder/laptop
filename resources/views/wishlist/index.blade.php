@extends('layouts.app')

@section('title', 'Danh sách yêu thích')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Danh sách yêu thích</h1>
        <p class="text-gray-600">{{ $wishlists->count() }} sản phẩm</p>
    </div>



    @if($wishlists->isEmpty())
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="mx-auto h-24 w-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Danh sách yêu thích trống</h3>
            <p class="text-gray-600 mb-6">Bạn chưa có sản phẩm yêu thích nào</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Khám phá sản phẩm
            </a>
        </div>
    @else
        <!-- Wishlist Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($wishlists as $wishlist)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow group">
                    <!-- Product Image -->
                    <div class="relative aspect-square bg-gray-100 overflow-hidden">
                        <a href="{{ route('products.show', $wishlist->product->slug) }}">
                            @if($wishlist->product->main_image)
                                <img src="{{ asset('storage/' . $wishlist->product->main_image) }}" 
                                     alt="{{ $wishlist->product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                                    </svg>
                                </div>
                            @endif
                        </a>

                        <!-- Badges -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            @if($wishlist->product->is_new)
                                <span class="bg-blue-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                    Mới
                                </span>
                            @endif
                            @if($wishlist->product->discount_percent > 0)
                                <span class="bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                                    -{{ $wishlist->product->discount_percent }}%
                                </span>
                            @endif
                        </div>

                        <!-- Remove Button -->
                        <button type="button" 
                                onclick="removeFromWishlist({{ $wishlist->id }})"
                                class="absolute top-4 right-4 bg-white p-2 rounded-full shadow-lg hover:bg-red-500 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <!-- Brand -->
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">
                            {{ $wishlist->product->brand->name }}
                        </p>

                        <!-- Name -->
                        <a href="{{ route('products.show', $wishlist->product->slug) }}">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 hover:text-blue-600 transition-colors">
                                {{ $wishlist->product->name }}
                            </h3>
                        </a>

                        <!-- Specs -->
                        <div class="text-xs text-gray-600 space-y-1 mb-3">
                            @if($wishlist->product->cpu)
                                <p class="line-clamp-1">{{ $wishlist->product->cpu }}</p>
                            @endif
                            @if($wishlist->product->ram)
                                <p>{{ $wishlist->product->ram }} | {{ $wishlist->product->storage }}</p>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="flex items-baseline gap-2 mb-4">
                            @if($wishlist->product->sale_price)
                                <span class="text-lg font-bold text-blue-600">
                                    {{ number_format($wishlist->product->sale_price, 0, ',', '.') }}₫
                                </span>
                                <span class="text-sm text-gray-400 line-through">
                                    {{ number_format($wishlist->product->price, 0, ',', '.') }}₫
                                </span>
                            @else
                                <span class="text-lg font-bold text-gray-900">
                                    {{ number_format($wishlist->product->price, 0, ',', '.') }}₫
                                </span>
                            @endif
                        </div>

                        <!-- Add to Cart Button -->
                        @if($wishlist->product->stock > 0)
                            <button onclick="addToCart({{ $wishlist->product->id }})" 
                                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Thêm vào giỏ hàng
                            </button>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded-lg cursor-not-allowed">
                                Hết hàng
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
<script>
function addToCart(productId) {
    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showToast('Đã thêm vào giỏ hàng! 🛒', 'success');
            setTimeout(() => location.reload(), 1000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
    });
}

async function removeFromWishlist(wishlistId) {
    const confirmed = await showConfirm(
        'Bạn có chắc muốn xóa sản phẩm này khỏi danh sách yêu thích?',
        'Xóa khỏi yêu thích'
    );
    
    if(confirmed) {
        try {
            const response = await fetch(`/wishlist/remove/${wishlistId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            
            const data = await response.json();
            
            if(response.ok && data.success) {
                showToast('Đã xóa khỏi danh sách yêu thích!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                throw new Error(data.message || 'Failed to remove');
            }
        } catch(error) {
            console.error('Error:', error);
            showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
        }
    }
}
</script>
@endpush
@endsection
