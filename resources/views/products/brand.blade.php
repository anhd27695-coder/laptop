@extends('layouts.app')

@section('title', $brand->name . ' - NextTech')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="section-container py-8">
            <nav class="flex mb-4 text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-900">Trang chủ</a></li>
                    <li><span class="text-gray-400">/</span></li>
                    <li><a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-900">Sản phẩm</a></li>
                    <li><span class="text-gray-400">/</span></li>
                    <li class="text-gray-900 font-medium">{{ $brand->name }}</li>
                </ol>
            </nav>
            <div class="flex items-center gap-4 mb-4">
                @if($brand->logo)
                    <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="h-16 object-contain">
                @endif
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900">{{ $brand->name }}</h1>
            </div>
            @if($brand->description)
                <p class="text-gray-600">{{ $brand->description }}</p>
            @endif
        </div>
    </div>
    
    <div class="section-container">
        <!-- Sort & View Options -->
        <div class="flex justify-between items-center mb-6">
            <p class="text-sm text-gray-600">
                Tìm thấy <span class="font-semibold">{{ $products->total() }}</span> sản phẩm
            </p>
            <select class="input-field w-auto text-sm">
                <option>Mới nhất</option>
                <option>Giá: Thấp đến cao</option>
                <option>Giá: Cao đến thấp</option>
                <option>Tên: A-Z</option>
            </select>
        </div>
        
        <!-- Products -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links('pagination::simple') }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Chưa có sản phẩm</h3>
                <p class="text-gray-600 mb-6">Thương hiệu này hiện chưa có sản phẩm nào</p>
                <a href="{{ route('products.index') }}" class="btn-primary inline-block">Xem tất cả sản phẩm</a>
            </div>
        @endif
    </div>
</div>

@endsection
