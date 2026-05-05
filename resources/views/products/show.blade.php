@extends('layouts.app')

@php
    $allImages = collect();
    if ($product->main_image) {
        $allImages->push($product->main_image);
    }
    $allImages = $allImages->merge($product->images->pluck('image_path'));
@endphp

@section('title', $product->name . ' - NextTech')
@section('meta_description', Str::limit($product->description, 155))

@section('content')

<section class="section-container">
    <div class="max-w-7xl mx-auto">
        
        <!-- Breadcrumb -->
        <nav class="flex mb-8 text-sm" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-900">Trang chủ</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><a href="{{ route('products.category', $product->category->slug) }}" class="text-gray-500 hover:text-gray-900">{{ $product->category->name }}</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li class="text-gray-900 font-medium">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            
            <!-- Product Images -->
            <!-- Product Images -->
            <div class="space-y-4">
                <div class="relative aspect-square bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm group">
                    @if($allImages->count() > 0)
                        <img src="{{ asset('storage/' . $allImages->first()) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover"
                             id="mainImage">
                        
                        @if($allImages->count() > 1)
                            {{-- Previous Button --}}
                            <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            
                            {{-- Next Button --}}
                            <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white p-3 rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                            
                            {{-- Image Counter --}}
                            <div class="absolute bottom-4 right-4 bg-black/60 text-white px-3 py-1 rounded-full text-sm">
                                <span id="currentImageIndex">1</span> / {{ $allImages->count() }}
                            </div>
                        @endif
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gray-100">
                            <svg class="w-24 h-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    @endif
                </div>

                @if($allImages->count() > 1)
                    <div class="grid grid-cols-5 gap-3" id="thumbnailContainer">
                        @foreach($allImages as $index => $imagePath)
                            <button class="aspect-square bg-white rounded-xl overflow-hidden border-2 {{ $index === 0 ? 'border-blue-500' : 'border-gray-200' }} hover:border-blue-500 transition-colors thumbnail-btn" data-index="{{ $index }}">
                                <img src="{{ asset('storage/' . $imagePath) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>


            <!-- Product Info -->
            <div>
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ $product->name }}</h1>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= floor($product->reviews->avg('rating') ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-2 text-sm text-gray-600">({{ $product->reviews->count() }} đánh giá)</span>
                        </div>
                        <span class="text-sm text-gray-500">|</span>
                        <span class="text-sm text-gray-600">Thương hiệu: <strong>{{ $product->brand->name }}</strong></span>
                    </div>
                </div>

                <div class="mb-8">
                    <div class="flex items-baseline gap-4 mb-4">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            {{-- Có giá sale --}}
                            <span class="text-4xl font-bold text-blue-600">{{ number_format($product->sale_price, 0, ',', '.') }}₫</span>
                            <span class="text-xl text-gray-400 line-through">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                            <span class="bg-red-500 text-white text-sm font-bold px-3 py-1 rounded-full">
                                -{{ round((($product->price - $product->sale_price) / $product->price) * 100) }}%
                            </span>
                        @else
                            {{-- Không có giá sale --}}
                            <span class="text-4xl font-bold text-blue-600">{{ number_format($product->price, 0, ',', '.') }}₫</span>
                            @if($product->compare_price && $product->compare_price > $product->price)
                                <span class="text-xl text-gray-400 line-through">{{ number_format($product->compare_price, 0, ',', '.') }}₫</span>
                                <span class="bg-red-500 text-white text-sm font-bold px-3 py-1 rounded-full">
                                    -{{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}%
                                </span>
                            @endif
                        @endif
                    </div>

                    <div class="mb-4 flex flex-wrap gap-3">
                        <button
                            type="button"
                            class="compare-toggle-btn bg-white text-sm px-5 py-3 border border-gray-200 rounded-lg text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300"
                            data-nexttech-compare-toggle="{{ $product->id }}"
                        >
                            <span class="inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                So sánh
                            </span>
                        </button>
                    </div>

                    @if($product->stock > 0)
                        <div class="flex items-center gap-2 text-green-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium">Còn hàng ({{ $product->stock }} sản phẩm)</span>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-red-600">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium">Hết hàng</span>
                        </div>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                @auth
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-8">
                            @csrf
                            <div class="flex items-center gap-4 mb-6">
                                <label class="text-gray-700 font-medium">Số lượng:</label>
                                <div class="flex items-center border-2 border-gray-200 rounded-lg">
                                    <button type="button" id="decreaseQty" class="px-4 py-3 hover:bg-gray-50 transition-colors">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                    </button>
                                    <input type="number" 
                                           name="quantity" 
                                           id="quantity" 
                                           value="1" 
                                           min="1" 
                                           max="{{ $product->stock }}"
                                           class="w-20 text-center border-x-2 border-gray-200 py-3 focus:outline-none font-semibold">
                                    <button type="button" id="increaseQty" class="px-4 py-3 hover:bg-gray-50 transition-colors">
                                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Color Selector - Variant Based --}}
                            @if($product->variants->count() > 0)
                                <div class="mb-6">
                                    <label class="block text-gray-700 font-medium mb-2">Màu sắc:</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($product->variants as $index => $variant)
                                            <button 
                                                type="button" 
                                                class="variant-option group relative p-2 border-2 rounded-lg transition-all duration-200 hover:scale-105 {{ $index === 0 ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300' }}"
                                                data-variant-id="{{ $variant->id }}"
                                                data-color-name="{{ $variant->color_name }}"
                                                data-price="{{ $variant->price ?? $product->price }}"
                                                data-sale-price="{{ $variant->sale_price ?? $product->sale_price }}"
                                                data-stock="{{ $variant->stock }}"
                                                data-main-image="{{ $variant->main_image }}"
                                                data-images="{{ json_encode($variant->images->pluck('image_path')->toArray()) }}"
                                                onclick="selectVariant(this)">
                                                
                                                {{-- Color Circle + Name (Horizontal) --}}
                                                <div class="flex items-center gap-2 mb-1">
                                                    <div class="relative">
                                                        <div
                                                            class="variant-color-dot w-6 h-6 rounded-full border {{ in_array(strtolower($variant->color_name), ['trắng', 'white', 'bạc', 'silver']) ? 'border-gray-300' : 'border-gray-200' }} shadow-sm"
                                                            data-bg-color="{{ $variant->color_code ?? '#6B7280' }}"
                                                        ></div>
                                                    </div>
                                                    
                                                    {{-- Color Name --}}
                                                    <span class="text-xs font-medium text-gray-700 whitespace-nowrap">{{ ucfirst($variant->color_name) }}</span>
                                                </div>
                                                
                                                {{-- Stock indicator (Below) --}}
                                                <div class="text-center">
                                                    @if($variant->stock > 0)
                                                        <span class="text-[10px] text-green-600">{{ $variant->stock }} sp</span>
                                                    @else
                                                        <span class="text-[10px] text-red-600">Hết</span>
                                                    @endif
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                    <input type="hidden" name="variant_id" id="selectedVariantId" value="{{ $product->variants->first()->id ?? '' }}">
                                </div>
                            @endif

                            <div class="flex gap-4">
                                <button type="submit" class="btn-primary flex-1 text-lg py-4">
                                    <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Thêm vào giỏ hàng
                                </button>
                                <a href="{{ route('cart.index') }}" class="btn-secondary px-6 py-4">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </a>
                            </div>
                        </form>
                    @endif
                @else
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 mb-8">
                        <p class="text-blue-800 mb-4">Vui lòng đăng nhập để mua hàng</p>
                        <a href="{{ route('login') }}" class="btn-primary inline-block">Đăng nhập</a>
                    </div>
                @endauth

                <!-- Product Features -->
                <div class="grid grid-cols-2 gap-4 p-6 bg-gray-50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-sm text-gray-700">Chính hãng 100%</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm text-gray-700">Giao hàng nhanh</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span class="text-sm text-gray-700">Bảo hành chính hãng</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span class="text-sm text-gray-700">Đổi trả 7 ngày</span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Product Description, Specs & Policies - 2 Column Layout with Equal Height -->
        <div class="grid grid-cols-1 lg:grid-cols-10 gap-8 items-start">
            <!-- Left Column: Description + Policies (65-70%) -->
            <div class="lg:col-span-7 flex flex-col gap-8">
                <!-- Description -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Mô tả sản phẩm</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>

                <!-- Policies Section -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Chính sách mua hàng
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Warranty -->
                        <div class="border-l-4 border-green-500 pl-4 py-3 bg-green-50 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Bảo hành chính hãng</h3>
                                    <p class="text-sm text-gray-600">Bảo hành {{ $product->warranty ?? '12 tháng' }} tại trung tâm chính hãng. Đổi mới 30 ngày nếu có lỗi NSX.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Return Policy -->
                        <div class="border-l-4 border-blue-500 pl-4 py-3 bg-blue-50 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Đổi trả linh hoạt</h3>
                                    <p class="text-sm text-gray-600">Đổi trả miễn phí trong 7 ngày. Hoàn tiền 100% nếu phát hiện hàng giả, hàng lỗi.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping -->
                        <div class="border-l-4 border-purple-500 pl-4 py-3 bg-purple-50 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-purple-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                </svg>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Giao hàng nhanh</h3>
                                    <p class="text-sm text-gray-600">Miễn phí nội thành HN (đơn từ 5tr). Toàn quốc 2-5 ngày. Giao trong ngày có phí.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment -->
                        <div class="border-l-4 border-orange-500 pl-4 py-3 bg-orange-50 rounded-r-lg">
                            <div class="flex items-start gap-3">
                                <svg class="w-6 h-6 text-orange-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                </svg>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">Thanh toán linh hoạt</h3>
                                    <p class="text-sm text-gray-600">COD, chuyển khoản, thẻ, ví điện tử. Trả góp 0% lãi suất qua thẻ tín dụng.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Specifications (30-35%) -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 lg:sticky lg:top-8 h-full">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Thông số kỹ thuật</h2>
                    <table class="w-full text-sm">
                        <tbody>
                            @if($product->cpu)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">CPU</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->cpu }}</td>
                                </tr>
                            @endif
                            @if($product->ram)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">RAM</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->ram }}</td>
                                </tr>
                            @endif
                            @if($product->storage)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Ổ cứng</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->storage }}</td>
                                </tr>
                            @endif
                            @if($product->screen_size)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Màn hình</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->screen_size }}</td>
                                </tr>
                            @endif
                            @if($product->graphics_card)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Card đồ họa</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->graphics_card }}</td>
                                </tr>
                            @endif
                        
                        @if($product->operating_system)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Hệ điều hành</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->operating_system }}</td>
                                </tr>
                        @endif
                        
                        @if($product->color)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Màu sắc</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->color }}</td>
                                </tr>
                        @endif
                        
                        @if($product->warranty)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 text-gray-600">Bảo hành</td>
                                    <td class="py-2 font-semibold text-gray-900 text-right">{{ $product->warranty }}</td>
                                </tr>
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Accessories Section -->
        @if($accessories->count() > 0)
        <div class="mt-12">
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-2xl p-8 border border-blue-100">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">🎁 Phụ kiện đi kèm</h2>
                        <p class="text-gray-600">Nâng cao trải nghiệm sử dụng của bạn</p>
                    </div>
                    <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold animate-pulse">
                        Giảm giá đặc biệt
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($accessories as $accessory)
                    <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                        <a href="{{ route('products.show', $accessory->slug) }}">
                            <div class="aspect-square bg-gray-50 overflow-hidden relative">
                                @if($accessory->main_image)
                                    <img src="{{ asset('storage/' . $accessory->main_image) }}" 
                                         alt="{{ $accessory->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                @endif
                                
                                <!-- Quick Add Badge -->
                                <div class="absolute top-2 right-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                    Mua kèm
                                </div>
                            </div>
                        </a>
                        
                        <div class="p-4">
                            <a href="{{ route('products.show', $accessory->slug) }}">
                                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors text-sm">
                                    {{ $accessory->name }}
                                </h3>
                            </a>
                            
                            <div class="flex items-center gap-1 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= floor($accessory->reviews->avg('rating') ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                                <span class="text-xs text-gray-500 ml-1">({{ $accessory->reviews->count() }})</span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-bold text-blue-600">
                                        {{ number_format($accessory->sale_price ?? $accessory->price, 0, ',', '.') }}₫
                                    </p>
                                    @if($accessory->sale_price && $accessory->sale_price < $accessory->price)
                                        <p class="text-xs text-gray-400 line-through">
                                            {{ number_format($accessory->price, 0, ',', '.') }}₫
                                        </p>
                                    @endif
                                </div>
                                
                                @auth
                                    @if($accessory->stock > 0)
                                    <form action="{{ route('cart.add', $accessory) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition-colors"
                                                title="Thêm vào giỏ">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600 bg-white rounded-lg py-3 px-4 inline-flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Mua kèm phụ kiện để được giảm giá thêm 5%
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Reviews Section -->
        <div class="mt-16">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Đánh giá sản phẩm</h2>
                    @auth
                        @if($product->stock > 0)
                        <button onclick="document.getElementById('reviewForm').scrollIntoView({behavior: 'smooth'})" 
                                class="btn-primary">
                            Viết đánh giá
                        </button>
                        @endif
                    @endauth
                </div>

                <!-- Rating Summary -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8 pb-8 border-b border-gray-200">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-gray-900 mb-2">
                            {{ number_format($product->reviews->avg('rating') ?? 0, 1) }}
                        </div>
                        <div class="flex items-center justify-center mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-6 h-6 {{ $i <= floor($product->reviews->avg('rating') ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-gray-600">{{ $product->reviews->count() }} đánh giá</p>
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        @for($i = 5; $i >= 1; $i--)
                            @php
                                $count = $product->reviews->where('rating', $i)->count();
                                $percentage = $product->reviews->count() > 0 ? ($count / $product->reviews->count()) * 100 : 0;
                            @endphp
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-600 w-12">{{ $i }} sao</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="review-bar-fill bg-yellow-400 h-2 rounded-full" data-review-pct="{{ (int) round(min(100, max(0, $percentage))) }}"></div>
                                </div>
                                <span class="text-sm text-gray-600 w-12 text-right">{{ $count }}</span>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Reviews List -->
                <div class="space-y-6 mb-8">
                    @forelse($product->reviews->take(5) as $review)
                    <div class="border-b border-gray-100 pb-6 last:border-0">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr($review->user->name, 0, 1) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                                        <div class="flex items-center gap-2 mt-1">
                                            <div class="flex">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endfor
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    @if($review->is_approved)
                                        <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded">Đã xác minh</span>
                                    @endif
                                </div>
                                <p class="text-gray-700 mt-2">{{ $review->comment }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <p class="text-gray-500">Chưa có đánh giá nào. Hãy là người đầu tiên đánh giá sản phẩm này!</p>
                    </div>
                    @endforelse
                </div>

                <!-- Review Form -->
                @auth
                    @if(isset($hasPurchased) && $hasPurchased)
                    <div id="reviewForm" class="bg-gray-50 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Viết đánh giá của bạn</h3>
                        <form action="{{ route('reviews.store', $product) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Đánh giá của bạn</label>
                                <div class="flex gap-2" id="starRating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <button type="button" class="star-btn text-gray-300 hover:text-yellow-400 transition-colors" data-rating="{{ $i }}">
                                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nhận xét</label>
                                <textarea name="comment" rows="4" required
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                          placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm..."></textarea>
                            </div>
                            <button type="submit" class="btn-primary">Gửi đánh giá</button>
                        </form>
                    </div>
                    @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
                        <svg class="w-12 h-12 text-yellow-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-yellow-800 font-medium">Bạn cần mua và nhận hàng thành công sản phẩm này để viết đánh giá.</p>
                    </div>
                    @endif
                @else
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-center">
                        <p class="text-blue-800 mb-4">Vui lòng đăng nhập để viết đánh giá</p>
                        <a href="{{ route('login') }}" class="btn-primary inline-block">Đăng nhập</a>
                    </div>
                @endauth
            </div>
        </div>

        @auth
            <x-recently-viewed-products :products="$recentlyViewedProducts" />
        @endauth

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Sản phẩm liên quan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <a href="{{ route('products.show', $relatedProduct->slug) }}" class="group">
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <div class="aspect-square bg-gray-50 overflow-hidden">
                            @if($relatedProduct->main_image)
                                <img src="{{ asset('storage/' . $relatedProduct->main_image) }}" 
                                     alt="{{ $relatedProduct->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                {{ $relatedProduct->name }}
                            </h3>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= floor($relatedProduct->reviews->avg('rating') ?? 0) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-500">({{ $relatedProduct->reviews->count() }})</span>
                            </div>
                            <p class="text-xl font-bold text-blue-600">
                                {{ number_format($relatedProduct->price, 0, ',', '.') }}₫
                            </p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- FAQ Section -->
        <div class="mt-16">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Câu hỏi thường gặp</h2>
                <div class="space-y-4">
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="faq-btn w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900">Sản phẩm có bảo hành không?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-700">Có, sản phẩm được bảo hành chính hãng {{ $product->warranty ?? '12 tháng' }}. Bảo hành bao gồm các lỗi do nhà sản xuất. Quý khách vui lòng giữ hóa đơn và tem bảo hành để được hỗ trợ tốt nhất.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="faq-btn w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900">Chính sách đổi trả như thế nào?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-700">Quý khách có thể đổi trả sản phẩm trong vòng 7 ngày kể từ ngày nhận hàng nếu sản phẩm còn nguyên vẹn, chưa qua sử dụng và có đầy đủ hóa đơn, phụ kiện đi kèm.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="faq-btn w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900">Thời gian giao hàng bao lâu?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-700">Thời gian giao hàng từ 1-3 ngày đối với nội thành Hà Nội và 3-7 ngày đối với các tỉnh thành khác. Chúng tôi hỗ trợ giao hàng nhanh trong ngày với phí phụ thu.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="faq-btn w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900">Có hỗ trợ trả góp không?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-700">Có, chúng tôi hỗ trợ trả góp 0% lãi suất qua thẻ tín dụng và các công ty tài chính. Thủ tục đơn giản, duyệt nhanh trong 30 phút.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <button class="faq-btn w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900">Sản phẩm có kèm phụ kiện gì không?</span>
                            <svg class="w-5 h-5 text-gray-500 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-6 py-4 bg-gray-50">
                            <p class="text-gray-700">Sản phẩm đi kèm đầy đủ phụ kiện theo tiêu chuẩn của nhà sản xuất bao gồm: sạc, cáp, sách hướng dẫn, thẻ bảo hành. Một số sản phẩm có tặng kèm chuột, balo laptop.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script type="application/json" id="product-page-config">
{!! json_encode([
    'maxStock' => (int) $product->stock,
    'storagePrefix' => rtrim(asset('storage'), '/') . '/',
    'images' => $allImages->values()->all(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cfgEl = document.getElementById('product-page-config');
    const cfg = cfgEl ? JSON.parse(cfgEl.textContent) : { maxStock: 0, storagePrefix: '', images: [] };
    const maxStock = cfg.maxStock;
    const images = Array.isArray(cfg.images) ? cfg.images : [];

    document.querySelectorAll('.compare-toggle-btn[data-nexttech-compare-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = parseInt(btn.getAttribute('data-nexttech-compare-toggle'), 10);
            if (window.nexttechCompare && !Number.isNaN(id)) {
                window.nexttechCompare.toggleById(id);
            }
        });
    });

    document.querySelectorAll('.variant-color-dot[data-bg-color]').forEach(function (el) {
        const c = el.getAttribute('data-bg-color');
        if (c) {
            el.style.backgroundColor = c;
        }
    });

    document.querySelectorAll('.review-bar-fill[data-review-pct]').forEach(function (el) {
        const p = el.getAttribute('data-review-pct');
        if (p !== null && p !== '') {
            el.style.width = p + '%';
        }
    });

    // Quantity controls
    const quantityInput = document.getElementById('quantity');
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty');

    if (decreaseBtn && increaseBtn && quantityInput) {
        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });

        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value < maxStock) {
                quantityInput.value = value + 1;
            }
        });
    }

    // Image slider
    const mainImage = document.getElementById('mainImage');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const thumbnails = document.querySelectorAll('.thumbnail-btn');
    const currentIndexEl = document.getElementById('currentImageIndex');

    let currentIndex = 0;
    let isAnimating = false;

    function updateImage(index) {
        if (isAnimating) return; // Prevent rapid clicking
        
        if (index < 0) index = images.length - 1;
        if (index >= images.length) index = 0;
        
        currentIndex = index;
        isAnimating = true;
        
        if (mainImage && images[index]) {
            // Add fade out effect
            mainImage.style.opacity = '0';
            mainImage.style.transition = 'opacity 0.3s ease-in-out';
            
            setTimeout(() => {
                mainImage.src = cfg.storagePrefix + images[index];
                // Fade in
                mainImage.style.opacity = '1';
                
                // Allow next animation after fade completes
                setTimeout(() => {
                    isAnimating = false;
                }, 300);
            }, 300);
        } else {
            isAnimating = false;
        }
        
        if (currentIndexEl) {
            currentIndexEl.textContent = currentIndex + 1;
        }
        
        // Update thumbnail active state
        thumbnails.forEach((thumb, i) => {
            if (i === currentIndex) {
                thumb.classList.remove('border-gray-200');
                thumb.classList.add('border-blue-500');
            } else {
                thumb.classList.remove('border-blue-500');
                thumb.classList.add('border-gray-200');
            }
        });
    }

    // Previous button
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            updateImage(currentIndex - 1);
        });
    }

    // Next button
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            updateImage(currentIndex + 1);
        });
    }

    // Thumbnail clicks
    thumbnails.forEach((thumb, index) => {
        thumb.addEventListener('click', function() {
            updateImage(index);
        });
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            updateImage(currentIndex - 1);
        } else if (e.key === 'ArrowRight') {
            updateImage(currentIndex + 1);
        }
    });

    // Star Rating
    const starBtns = document.querySelectorAll('.star-btn');
    const ratingInput = document.getElementById('ratingInput');
    
    starBtns.forEach((btn, index) => {
        btn.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            ratingInput.value = rating;
            
            // Update star colors
            starBtns.forEach((star, i) => {
                if (i < rating) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-400');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        });
        
        // Hover effect
        btn.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            starBtns.forEach((star, i) => {
                if (i < rating) {
                    star.classList.add('text-yellow-400');
                }
            });
        });
    });
    
    // Reset on mouse leave
    const starRating = document.getElementById('starRating');
    if (starRating) {
        starRating.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value) || 0;
            starBtns.forEach((star, i) => {
                if (i < currentRating) {
                    star.classList.add('text-yellow-400');
                    star.classList.remove('text-gray-300');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        });
    }

    window.__nexttechUpdateProductImage = updateImage;

    // FAQ Accordion
    const faqBtns = document.querySelectorAll('.faq-btn');
    faqBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('svg');
            
            // Close all other FAQs
            faqBtns.forEach(otherBtn => {
                if (otherBtn !== this) {
                    otherBtn.nextElementSibling.classList.add('hidden');
                    otherBtn.querySelector('svg').classList.remove('rotate-180');
                }
            });
            
            // Toggle current FAQ
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        });
    });
});

// Variant selection function (defined globally so it can be called from onclick)
function selectVariant(button) {
    // Remove active state from all variant buttons
    const allVariantButtons = document.querySelectorAll('.variant-option');
    allVariantButtons.forEach(btn => {
        btn.classList.remove('border-blue-500', 'bg-blue-50');
        btn.classList.add('border-gray-200');
    });
    
    // Add active state to selected button
    button.classList.remove('border-gray-200');
    button.classList.add('border-blue-500', 'bg-blue-50');
    
    // Get variant data
    const variantId = button.getAttribute('data-variant-id');
    const colorName = button.getAttribute('data-color-name');
    const price = parseFloat(button.getAttribute('data-price'));
    const salePrice = button.getAttribute('data-sale-price') !== 'null' ? parseFloat(button.getAttribute('data-sale-price')) : null;
    const stock = parseInt(button.getAttribute('data-stock'));
    const mainImage = button.getAttribute('data-main-image');
    const images = JSON.parse(button.getAttribute('data-images') || '[]');
    
    // Update hidden input
    const hiddenInput = document.getElementById('selectedVariantId');
    if (hiddenInput) {
        hiddenInput.value = variantId;
    }
    
    // Update main product image if variant has main image
    const mainImageEl = document.getElementById('mainImage');
    if (mainImageEl && mainImage && mainImage !== 'null' && mainImage.trim() !== '') {
        mainImageEl.style.opacity = '0';
        setTimeout(() => {
            mainImageEl.src = '/storage/' + mainImage;
            mainImageEl.style.opacity = '1';
        }, 200);
    }
    
    // Update price display
    const priceContainer = document.querySelector('.text-4xl.font-bold.text-blue-600');
    if (priceContainer) {
        const effectivePrice = salePrice || price;
        priceContainer.textContent = new Intl.NumberFormat('vi-VN').format(effectivePrice) + '₫';
    }
    
    // Update original price if sale price exists
    const originalPriceEl = document.querySelector('.text-xl.text-gray-400.line-through');
    if (salePrice && originalPriceEl) {
        originalPriceEl.textContent = new Intl.NumberFormat('vi-VN').format(price) + '₫';
        originalPriceEl.classList.remove('hidden');
        
        // Update discount badge
        const discountBadge = document.querySelector('.bg-red-500.text-white');
        if (discountBadge) {
            const discountPercent = Math.round(((price - salePrice) / price) * 100);
            discountBadge.textContent = '-' + discountPercent + '%';
        }
    } else if (originalPriceEl) {
        originalPriceEl.classList.add('hidden');
    }
    
    // Update stock display
    const stockDisplay = document.querySelector('.text-green-600.font-medium, .text-red-600.font-medium');
    if (stockDisplay) {
        if (stock > 0) {
            stockDisplay.className = 'font-medium text-green-600';
            stockDisplay.innerHTML = `<svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>Còn hàng (${stock} sản phẩm)`;
        } else {
            stockDisplay.className = 'font-medium text-red-600';
            stockDisplay.innerHTML = `<svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>Hết hàng`;
        }
    }
    
    // Update quantity input max value
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        quantityInput.max = stock;
        if (parseInt(quantityInput.value) > stock) {
            quantityInput.value = stock > 0 ? 1 : 0;
        }
    }
    
    // Update image gallery if variant has images
    if (images.length > 0) {
        // Add main image to the beginning if it exists
        let allImages = [];
        if (mainImage && mainImage !== 'null') {
            allImages.push(mainImage);
        }
        allImages = allImages.concat(images);
        
        // Update thumbnail container
        const thumbnailContainer = document.getElementById('thumbnailContainer');
        if (thumbnailContainer && allImages.length > 1) {
            thumbnailContainer.innerHTML = '';
            allImages.forEach((imagePath, index) => {
                if (!imagePath || imagePath === 'null' || imagePath.trim() === '') {
                    return; // skip invalid path
                }
                const button = document.createElement('button');
                button.className = `aspect-square bg-white rounded-xl overflow-hidden border-2 ${index === 0 ? 'border-blue-500' : 'border-gray-200'} hover:border-blue-500 transition-colors thumbnail-btn`;
                button.setAttribute('data-index', index);
                button.innerHTML = `<img src="/storage/${imagePath}" alt="Product image" class="w-full h-full object-cover">`;
                button.addEventListener('click', function() {
                    if (typeof window.__nexttechUpdateProductImage === 'function') {
                        window.__nexttechUpdateProductImage(index);
                    }
                });
                thumbnailContainer.appendChild(button);
            });
        }
    }
    
    console.log('Variant selected:', {variantId, colorName, price, salePrice, stock, mainImage, images});
}


</script>
@endpush
