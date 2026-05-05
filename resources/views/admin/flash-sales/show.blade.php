@extends('layouts.admin')

@section('title', 'Chi tiết Flash Sale')

@section('header_title', 'Chi tiết Flash Sale')

@section('header_subtitle', 'Quản lý sản phẩm trong Flash Sale')

@section('content')
<div class="container mx-auto px-4 py-6 space-y-6">
    <!-- Flash Sale Info Card -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $flashSale->name }}</h1>
                <p class="text-gray-600 mt-1">{{ $flashSale->description }}</p>
                <div class="flex items-center mt-2 space-x-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($flashSale->status == 'active') bg-green-100 text-green-800
                        @elseif($flashSale->status == 'upcoming') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800 @endif">
                        @if($flashSale->status == 'active') Hoạt động
                        @elseif($flashSale->status == 'upcoming') Sắp diễn ra
                        @else Kết thúc @endif
                    </span>
                    <span class="text-sm text-gray-500">
                        {{ $flashSale->start_at->format('d/m/Y H:i') }} -
                        {{ $flashSale->end_at->format('d/m/Y H:i') }}
                    </span>
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.flash-sales.edit', $flashSale) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-edit mr-2"></i>Chỉnh sửa
                </a>
                <a href="{{ route('admin.flash-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Quay lại
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tổng sản phẩm</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $flashSale->products->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Đã bán</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $flashSale->products->sum('pivot.sold_quantity') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100">
                    <i class="fas fa-warehouse text-orange-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Tồn kho</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $flashSale->products->sum('pivot.quantity') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100">
                    <i class="fas fa-clock text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Còn lại</p>
                    <p class="text-2xl font-bold text-gray-900">
                        @php
                            $remaining = $flashSale->products->sum('pivot.quantity') - $flashSale->products->sum('pivot.sold_quantity');
                        @endphp
                        {{ max(0, $remaining) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Product List Card -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Danh sách sản phẩm</h2>
            <!-- add product button triggers a simple modal -->
            <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium" data-toggle="modal" data-target="#addProductModal">
                <i class="fas fa-plus mr-2"></i>Thêm sản phẩm
            </button>
        </div>

        <!-- Search and Filter Bar (optional) -->
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Tìm kiếm sản phẩm..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            <div class="flex gap-2">
                <select id="sortSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">Sắp xếp theo</option>
                    <option value="name">Tên sản phẩm</option>
                    <option value="flash_price">Giá Flash Sale</option>
                    <option value="discount">Giảm giá</option>
                    <option value="stock">Tồn kho</option>
                </select>
            </div>
        </div>

        <!-- Modal for adding a new product -->
        <div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-labelledby="addProductModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addProductModalLabel">Thêm sản phẩm vào Flash Sale</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.flash-sales.products.add', $flashSale) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <!-- simplified vertical layout -->
                            <div class="space-y-4">
                                <div>
                                    <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Chọn sản phẩm</label>
                                    <select name="product_id" id="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                        <option value="">Chọn sản phẩm...</option>
                                        @foreach(\App\Models\Product::whereNotIn('id', $flashSale->products->pluck('id'))->get() as $product)
                                        <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="original_price" class="block text-sm font-medium text-gray-700 mb-1">Giá gốc</label>
                                    <input type="number" name="original_price" id="original_price" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                </div>

                                <div>
                                    <label for="flash_price" class="block text-sm font-medium text-gray-700 mb-1">Giá Flash Sale</label>
                                    <input type="number" name="flash_price" id="flash_price" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                </div>

                                <div>
                                    <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-1">Số lượng</label>
                                    <input type="number" name="stock_quantity" id="stock_quantity" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" required>
                                </div>

                                <div>
                                    <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Độ ưu tiên</label>
                                    <input type="number" name="priority" id="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" value="0">
                                </div>

                                <div>
                                    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                                    <select name="is_active" id="is_active" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                                        <option value="1">Hoạt động</option>
                                        <option value="0">Tạm dừng</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200" data-dismiss="modal">Hủy</button>
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 border border-red-500 rounded-lg hover:bg-red-600">Lưu</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hình ảnh</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tên sản phẩm</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá gốc</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giá Flash Sale</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Giảm giá</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tồn kho</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Đã bán</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="productTableBody">
                    @foreach($flashSale->products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <img src="{{ asset('storage/' . $product->product->image) }}" alt="{{ $product->product->name }}" class="h-12 w-12 object-cover rounded-lg">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $product->product->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-500 line-through">{{ number_format($product->product->price) }}đ</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-red-600">{{ number_format($product->flash_price) }}đ</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $discount = round((($product->product->price - $product->flash_price) / $product->product->price) * 100);
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                -{{ $discount }}%
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $product->quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $product->sold_quantity }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($product->is_active) bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                @if($product->is_active) Hoạt động @else Tạm dừng @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <form action="{{ route('admin.flash-sales.products.remove', [$flashSale, $product]) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm {{ addslashes($product->product->name) }} khỏi Flash Sale?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="flex items-center text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash mr-1"></i>
                                    <span class="text-sm">Xóa</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-700">
                Hiển thị {{ $flashSale->products->count() }} sản phẩm
            </div>
            <div class="flex space-x-2">
                <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 disabled:opacity-50" disabled>
                    <i class="fas fa-chevron-left mr-1"></i>Trước
                </button>
                <button class="px-3 py-1 bg-red-500 text-white border border-red-500 rounded text-sm hover:bg-red-600">
                    1
                </button>
                <button class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50 disabled:opacity-50" disabled>
                    Sau<i class="fas fa-chevron-right ml-1"></i>
                </button>
            </div>
        </div>



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const productTableBody = document.getElementById('productTableBody');
    const rows = productTableBody.querySelectorAll('tr');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        rows.forEach(row => {
            const productName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            if (productName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Sort functionality
    const sortSelect = document.getElementById('sortSelect');
    sortSelect.addEventListener('change', function() {
        const sortBy = this.value;
        if (!sortBy) return;

        const rowsArray = Array.from(rows);
        rowsArray.sort((a, b) => {
            let aValue, bValue;
            switch(sortBy) {
                case 'name':
                    aValue = a.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    bValue = b.querySelector('td:nth-child(2)').textContent.toLowerCase();
                    return aValue.localeCompare(bValue);
                case 'flash_price':
                    aValue = parseInt(a.querySelector('td:nth-child(4)').textContent.replace(/[^\d]/g, ''));
                    bValue = parseInt(b.querySelector('td:nth-child(4)').textContent.replace(/[^\d]/g, ''));
                    return aValue - bValue;
                case 'discount':
                    aValue = parseInt(a.querySelector('td:nth-child(5)').textContent.replace(/[^\d]/g, ''));
                    bValue = parseInt(b.querySelector('td:nth-child(5)').textContent.replace(/[^\d]/g, ''));
                    return bValue - aValue; // Higher discount first
                case 'stock':
                    aValue = parseInt(a.querySelector('td:nth-child(6)').textContent);
                    bValue = parseInt(b.querySelector('td:nth-child(6)').textContent);
                    return bValue - aValue; // Higher stock first
            }
        });

        rowsArray.forEach(row => productTableBody.appendChild(row));
    });

    // Update original price when product is selected in add modal
    const productSelect = document.getElementById('product_id');
    const originalPriceInput = document.getElementById('original_price');
    const flashPriceInput = document.getElementById('flash_price');

    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const originalPrice = selectedOption.getAttribute('data-price');
        if (originalPrice) {
            originalPriceInput.value = originalPrice;
            flashPriceInput.placeholder = `Giá gốc: ${originalPrice}đ`;
        }
    });
});
</script>

@endsection
