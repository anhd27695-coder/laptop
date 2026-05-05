@extends('layouts.app')

@section('title', 'Sản phẩm - NextTech')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <!-- Page Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="section-container py-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Tất cả sản phẩm</h1>
            <p class="text-gray-600">Khám phá bộ sưu tập laptop cao cấp của chúng tôi</p>
        </div>
    </div>
    
    <div class="section-container">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar Filters -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="card p-6 sticky top-20">
                    <h3 class="font-semibold text-gray-900 mb-4">Bộ lọc</h3>
                    
                    <form id="filterForm" action="{{ route('products.index') }}" method="GET">
                        <!-- Categories -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Danh mục</h4>
                            <div class="space-y-2">
                                @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" 
                                               name="categories[]" 
                                               value="{{ $category->id }}" 
                                               {{ in_array($category->id, request('categories', [])) ? 'checked' : '' }}
                                               class="rounded text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">{{ $category->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Brands -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Thương hiệu</h4>
                            <div class="space-y-2">
                                @foreach(\App\Models\Brand::where('is_active', true)->get() as $brand)
                                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                        <input type="checkbox" 
                                               name="brands[]" 
                                               value="{{ $brand->id }}" 
                                               {{ in_array($brand->id, request('brands', [])) ? 'checked' : '' }}
                                               class="rounded text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2 text-sm text-gray-700">{{ $brand->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-6">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Khoảng giá</h4>
                            <div class="space-y-2">
                                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                    <input type="radio" 
                                           name="price" 
                                           value="0-10000000" 
                                           {{ request('price') == '0-10000000' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Dưới 10 triệu</span>
                                </label>
                                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                    <input type="radio" 
                                           name="price" 
                                           value="10000000-20000000" 
                                           {{ request('price') == '10000000-20000000' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">10 - 20 triệu</span>
                                </label>
                                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                    <input type="radio" 
                                           name="price" 
                                           value="20000000-30000000" 
                                           {{ request('price') == '20000000-30000000' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">20 - 30 triệu</span>
                                </label>
                                <label class="flex items-center cursor-pointer hover:bg-gray-50 p-1 rounded transition-colors">
                                    <input type="radio" 
                                           name="price" 
                                           value="30000000-999999999" 
                                           {{ request('price') == '30000000-999999999' ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Trên 30 triệu</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="space-y-2">
                            <button type="submit" class="w-full btn-primary">Áp dụng</button>
                            @if(request()->hasAny(['categories', 'brands', 'price']))
                                <a href="{{ route('products.index') }}" class="w-full btn-secondary block text-center">Xóa bộ lọc</a>
                            @endif
                        </div>
                    </form>
                </div>
            </aside>
            
            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Sort & View Options -->
                <div class="flex justify-between items-center mb-6">
                    <p class="text-sm text-gray-600">
                        Hiển thị <span class="font-semibold">{{ $products->count() }}</span> sản phẩm
                    </p>
                    <select class="input-field w-auto text-sm cursor-pointer" onchange="updateSort(this.value)">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến cao</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá: Cao đến thấp</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Tên: A-Z</option>
                    </select>
                </div>
                
                <!-- Products -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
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
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Không tìm thấy sản phẩm</h3>
                        <p class="text-gray-600">Thử thay đổi bộ lọc hoặc tìm kiếm khác</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function updateSort(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', value);
    window.location.href = url.toString();
}
</script>

@endsection
