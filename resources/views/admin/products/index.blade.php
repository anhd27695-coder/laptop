@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('header_title', 'Quản lý sản phẩm')
@section('header_subtitle', 'Quản lý danh sách sản phẩm của cửa hàng')

@section('content')
<div class="p-6">
    {{-- Filters & Actions --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Bộ lọc</h3>
            <a href="{{ route('admin.products.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
               title="Thêm sản phẩm mới">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Thêm sản phẩm</span>
            </a>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div class="md:col-span-2">
                    <input type="text" 
                           name="search" 
                           class="input-field" 
                           placeholder="Tìm kiếm theo tên, SKU..." 
                           value="{{ request('search') }}">
                </div>
                <div>
                    <select name="category" class="input-field">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="brand" class="input-field">
                        <option value="">Tất cả thương hiệu</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="status" class="input-field">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang bán</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Ngừng bán</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 h-11 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors min-w-[100px]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Lọc</span>
                    </button>
                    @if(request()->hasAny(['search', 'category', 'brand', 'status']))
                        <a href="{{ route('admin.products.index') }}" 
                           class="inline-flex items-center justify-center w-11 h-11 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition-colors"
                           title="Xóa bộ lọc">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- Products Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">
                Danh sách sản phẩm 
                <span class="text-sm font-normal text-gray-500">({{ $products->total() }} sản phẩm)</span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Danh mục</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : 'https://placehold.co/100x100?text=No+Image' }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-16 h-16 object-cover rounded-lg bg-gray-100"
                                         onerror="this.src='https://placehold.co/100x100?text=No+Image'">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="flex gap-2 mt-1">
                                            @if($product->is_featured)
                                                <span class="px-2 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800 rounded">Nổi bật</span>
                                            @endif
                                            @if($product->is_new)
                                                <span class="px-2 py-0.5 text-xs font-medium bg-green-100 text-green-800 rounded">Mới</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $product->category->name ?? '-' }}
                                <div class="text-xs text-gray-500">{{ $product->brand->name ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($product->sale_price)
                                    <div class="text-sm font-semibold text-red-600">{{ number_format($product->sale_price) }}₫</div>
                                    <div class="text-xs text-gray-500 line-through">{{ number_format($product->price) }}₫</div>
                                @else
                                    <div class="text-sm font-semibold text-gray-900">{{ number_format($product->price) }}₫</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 text-xs font-medium rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }} transition-colors">
                                        {{ $product->is_active ? 'Đang bán' : 'Ngừng bán' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button"
                                            onclick="showProductModal({{ $product->id }})"
                                            class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors"
                                            title="Xem chi tiết">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="Sửa">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                title="Xóa">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                                <p class="mt-4 text-gray-500">Không tìm thấy sản phẩm nào</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    {{-- Product Quick View Modal --}}
    <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between sticky top-0 bg-white">
                <h3 class="text-xl font-bold text-gray-900">Chi tiết sản phẩm</h3>
                <button onclick="closeProductModal()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="productModalContent" class="p-6">
                <div class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const products = {!! json_encode($products->map(function($p) {
    return [
        'id' => $p->id,
        'name' => $p->name,
        'sku' => $p->sku,
        'price' => $p->price,
        'sale_price' => $p->sale_price,
        'stock' => $p->stock,
        'category' => $p->category->name ?? '-',
        'brand' => $p->brand->name ?? '-',
        'description' => $p->description,
        'cpu' => $p->cpu,
        'ram' => $p->ram,
        'storage' => $p->storage,
        'screen_size' => $p->screen_size,
        'graphics_card' => $p->graphics_card,
        'operating_system' => $p->operating_system,
        'color' => $p->color,
        'warranty' => $p->warranty,
        'main_image' => $p->main_image ? asset('storage/' . $p->main_image) : null,
        'is_active' => $p->is_active,
        'is_featured' => $p->is_featured,
        'is_new' => $p->is_new,
    ];
})->values()) !!};


function showProductModal(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;

    const modal = document.getElementById('productModal');
    const content = document.getElementById('productModalContent');
    
    content.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="rounded-lg overflow-hidden bg-gray-100 aspect-video flex items-center justify-center">
                    <img src="${product.main_image || 'https://placehold.co/600x400?text=No+Image'}" 
                         alt="${product.name}" 
                         class="w-full h-full object-cover"
                         onerror="this.src='https://placehold.co/600x400?text=No+Image'">
                </div>
                <div class="mt-4 flex gap-2">
                    ${product.is_featured ? '<span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Nổi bật</span>' : ''}
                    ${product.is_new ? '<span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Mới</span>' : ''}
                    <span class="px-3 py-1 text-xs font-medium rounded-full ${product.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'}">
                        ${product.is_active ? 'Đang bán' : 'Ngừng bán'}
                    </span>
                </div>
            </div>
            <div>
                <h4 class="text-2xl font-bold text-gray-900 mb-2">${product.name}</h4>
                <p class="text-sm text-gray-500 mb-4">SKU: ${product.sku}</p>
                
                <div class="mb-4">
                    ${product.sale_price ? 
                        `<div class="text-2xl font-bold text-red-600">${new Intl.NumberFormat('vi-VN').format(product.sale_price)}₫</div>
                         <div class="text-sm text-gray-500 line-through">${new Intl.NumberFormat('vi-VN').format(product.price)}₫</div>` :
                        `<div class="text-2xl font-bold text-gray-900">${new Intl.NumberFormat('vi-VN').format(product.price)}₫</div>`
                    }
                </div>

                <div class="space-y-3 mb-6">
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 w-32">Danh mục:</span>
                        <span class="text-sm font-medium text-gray-900">${product.category}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 w-32">Thương hiệu:</span>
                        <span class="text-sm font-medium text-gray-900">${product.brand}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-600 w-32">Tồn kho:</span>
                        <span class="px-3 py-1 text-xs font-medium rounded-full ${product.stock > 10 ? 'bg-green-100 text-green-800' : (product.stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800')}">
                            ${product.stock} sản phẩm
                        </span>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <h5 class="font-semibold text-gray-900 mb-3">Thông số kỹ thuật</h5>
                    <div class="space-y-2 text-sm">
                        ${product.cpu ? `<div class="flex"><span class="text-gray-600 w-32">CPU:</span><span class="text-gray-900">${product.cpu}</span></div>` : ''}
                        ${product.ram ? `<div class="flex"><span class="text-gray-600 w-32">RAM:</span><span class="text-gray-900">${product.ram}</span></div>` : ''}
                        ${product.storage ? `<div class="flex"><span class="text-gray-600 w-32">Ổ cứng:</span><span class="text-gray-900">${product.storage}</span></div>` : ''}
                        ${product.screen_size ? `<div class="flex"><span class="text-gray-600 w-32">Màn hình:</span><span class="text-gray-900">${product.screen_size}</span></div>` : ''}
                        ${product.graphics_card ? `<div class="flex"><span class="text-gray-600 w-32">Card đồ họa:</span><span class="text-gray-900">${product.graphics_card}</span></div>` : ''}
                        ${product.operating_system ? `<div class="flex"><span class="text-gray-600 w-32">Hệ điều hành:</span><span class="text-gray-900">${product.operating_system}</span></div>` : ''}
                        ${product.color ? `<div class="flex"><span class="text-gray-600 w-32">Màu sắc:</span><span class="text-gray-900">${product.color}</span></div>` : ''}
                        ${product.warranty ? `<div class="flex"><span class="text-gray-600 w-32">Bảo hành:</span><span class="text-gray-900">${product.warranty}</span></div>` : ''}
                    </div>
                </div>

                ${product.description ? `
                    <div class="border-t pt-4 mt-4">
                        <h5 class="font-semibold text-gray-900 mb-2">Mô tả</h5>
                        <p class="text-sm text-gray-600">${product.description}</p>
                    </div>
                ` : ''}
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    const modal = document.getElementById('productModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.getElementById('productModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeProductModal();
    }
});
</script>

@endsection
