@extends('layouts.app')

@section('title', 'NextTech - Cửa Hàng Laptop & Công Nghệ Hàng Đầu')
@section('meta_description', 'Khám phá bộ sưu tập laptop cao cấp với thiết kế đẳng cấp và hiệu năng vượt trội. Giá tốt nhất, ưu đãi hấp dẫn.')

@section('content')

<!-- Banner Carousel (Main Hero) -->
<section class="w-full">
    @include('components.banner-carousel')
</section>

<!-- Flash Sale Section -->
@include('components.flash-sale')

<!-- Gift Promotion Section -->
@include('components.gift-promotion')

<!-- Best Sellers Section -->
@include('components.best-sellers')

<!-- Hot Deals Banner -->
<section class="section-container">
    <div class="hot-deal-bg rounded-2xl p-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-red-400/20 to-orange-400/20 rounded-full blur-3xl"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-8 h-8 text-red-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"/>
                        </svg>
                        <h2 class="text-3xl font-bold text-gray-900">Ưu Đãi Hot Trong Tuần</h2>
                    </div>
                    <p class="text-gray-700 text-lg">Giảm giá lên đến 40% cho các sản phẩm được chọn lọc</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn-accent">
                    Xem ngay
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-container bg-gradient-to-b from-gray-50 to-white">
    <div class="section-header">
        <h2 class="section-title">Danh Mục Sản Phẩm</h2>
        <p class="section-subtitle">Tìm kiếm theo nhu cầu của bạn</p>
    </div>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('products.category', $category->slug) }}" 
               class="category-card">
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" 
                         alt="{{ $category->name }}" 
                         class="category-icon">
                @else
                    <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                        </svg>
                    </div>
                @endif
                <h3 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors text-sm">
                    {{ $category->name }}
                </h3>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products -->
<section id="featured" class="section-container">
    <div class="section-header">
        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-4 py-2 rounded-full mb-4">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
            <span class="font-bold text-sm">ĐƯỢC YÊU THÍCH NHẤT</span>
        </div>
        <h2 class="section-title">Sản Phẩm Nổi Bật</h2>
        <p class="section-subtitle">Được lựa chọn kỹ lưỡng cho bạn</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
    
    <div class="text-center mt-12">
        <a href="{{ route('products.index') }}" class="btn-primary inline-flex items-center gap-2">
            Xem tất cả sản phẩm
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>
</section>

<!-- New Products -->
@if($newProducts->count() > 0)
<section class="section-container bg-gradient-to-b from-white to-gray-50">
    <div class="section-header">
        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-4 py-2 rounded-full mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span class="font-bold text-sm">MỚI RA MẮT</span>
        </div>
        <h2 class="section-title">Sản Phẩm Mới Nhất</h2>
        <p class="section-subtitle">Những mẫu laptop mới nhất vừa ra mắt</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($newProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif

<!-- Brands Section -->
<section class="section-container">
    <div class="section-header">
        <h2 class="section-title">Thương Hiệu Uy Tín</h2>
        <p class="section-subtitle">Đối tác chính hãng hàng đầu</p>
    </div>
    
    <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
        @foreach($brands as $brand)
            <a href="{{ route('products.brand', $brand->slug) }}" 
               class="bg-white rounded-xl p-6 flex items-center justify-center hover:shadow-xl transition-all duration-300 group border border-gray-100 hover:border-blue-200">
                @if($brand->logo)
                    <img src="{{ asset('storage/' . $brand->logo) }}" 
                         alt="{{ $brand->name }}" 
                         class="max-h-12 w-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300">
                @else
                    <span class="text-base font-bold text-gray-400 group-hover:text-blue-600 transition-colors">
                        {{ $brand->name }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>
</section>

<!-- Features Section -->
<section class="section-container">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-center bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Chính Hãng 100%</h3>
            <p class="text-gray-600">Cam kết sản phẩm chính hãng, bảo hành toàn quốc</p>
        </div>
        
        <div class="text-center bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Giao Hàng Nhanh</h3>
            <p class="text-gray-600">Miễn phí vận chuyển toàn quốc cho đơn hàng trên 10 triệu</p>
        </div>
        
        <div class="text-center bg-white rounded-2xl p-8 border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="w-20 h-20 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-gray-900">Hỗ Trợ 24/7</h3>
            <p class="text-gray-600">Đội ngũ tư vấn chuyên nghiệp, hỗ trợ mọi lúc mọi nơi</p>
        </div>
    </div>
</section>

@endsection
