@extends('layouts.app')

@section('title', 'Tìm kiếm: ' . $query . ' - NextTech')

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
                    <li class="text-gray-900 font-medium">Tìm kiếm</li>
                </ol>
            </nav>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                Kết quả tìm kiếm: <span class="text-blue-600">"{{ $query }}"</span>
            </h1>
            <p class="text-gray-600">Tìm thấy {{ $products->total() }} sản phẩm</p>
        </div>
    </div>
    
    <div class="section-container">
        <!-- Search Again -->
        <div class="mb-8">
            <form action="{{ route('products.search') }}" method="GET" class="relative max-w-2xl">
                <input type="text" 
                       name="q" 
                       value="{{ $query }}"
                       placeholder="Tìm kiếm laptop, phụ kiện..." 
                       class="w-full input-field pl-12">
                <svg class="w-5 h-5 absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </form>
        </div>

        <!-- Sort & View Options -->
        @if($products->count() > 0)
            <div class="flex justify-between items-center mb-6">
                <p class="text-sm text-gray-600">
                    Hiển thị <span class="font-semibold">{{ $products->count() }}</span> trong tổng số <span class="font-semibold">{{ $products->total() }}</span> kết quả
                </p>
                <select class="input-field w-auto text-sm">
                    <option>Mới nhất</option>
                    <option>Giá: Thấp đến cao</option>
                    <option>Giá: Cao đến thấp</option>
                    <option>Tên: A-Z</option>
                </select>
            </div>
        @endif
        
        <!-- Products -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->appends(['q' => $query])->links('pagination::simple') }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Không tìm thấy kết quả</h3>
                <p class="text-gray-600 mb-6">Không tìm thấy sản phẩm nào phù hợp với từ khóa "{{ $query }}"</p>
                <div class="space-x-4">
                    <a href="{{ route('products.index') }}" class="btn-primary inline-block">Xem tất cả sản phẩm</a>
                    <button onclick="document.querySelector('input[name=q]').focus()" class="btn-secondary inline-block">Tìm kiếm lại</button>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
