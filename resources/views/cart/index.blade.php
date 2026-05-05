@extends('layouts.app')

@section('title', 'Giỏ hàng - NextTech')

@section('content')

<section class="section-container min-h-screen">
    <div class="max-w-6xl mx-auto">
        
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Giỏ hàng của bạn</h1>
            <p class="text-gray-600 mt-2">{{ $cartItems->count() }} sản phẩm</p>
        </div>

        @if($cartItems->isEmpty())
            <!-- Empty Cart -->
            <div class="bg-white rounded-2xl p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Giỏ hàng trống</h2>
                <p class="text-gray-600 mb-6">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="{{ route('products.index') }}" class="btn-primary inline-block">
                    Tiếp tục mua sắm
                </a>
            </div>
        @else
            <!-- Cart Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    <!-- Select All Header -->
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-3">
                        <input type="checkbox" 
                               id="selectAll" 
                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                        <label for="selectAll" class="font-semibold text-gray-900 cursor-pointer select-none">
                            Chọn tất cả ({{ $cartItems->count() }} sản phẩm)
                        </label>
                    </div>

                    @foreach($cartItems as $item)
                        @php $dataPrice = $item->flash_price !== null ? $item->flash_price : $item->product->price; @endphp
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow cart-item" 
                             data-item-id="{{ $item->id }}"
                             data-price="{{ $dataPrice }}"
                             data-quantity="{{ $item->quantity }}">
                            <div class="flex gap-6">
                                <!-- Checkbox -->
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           class="item-checkbox w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer"
                                           data-item-id="{{ $item->id }}"
                                           data-price="{{ $dataPrice }}"
                                           data-quantity="{{ $item->quantity }}"
                                           checked>
                                </div>

                                <!-- Product Image -->
                                <div class="w-24 h-24 flex-shrink-0">
                                    @if($item->product->main_image)
                                        <img src="{{ asset('storage/' . $item->product->main_image) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="w-full h-full object-cover rounded-xl">
                                    @else
                                        <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">
                                        @if($item->flash_price !== null)
                                            <span class="relative inline-block">
                                                {{ $item->product->name }}
                                                <span class="absolute top-0 right-0 -mt-1 -mr-2 bg-red-500 text-white text-xs font-bold px-1 rounded">Flash Sale</span>
                                            </span>
                                        @else
                                            <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-blue-600 transition-colors">
                                                {{ $item->product->name }}
                                            </a>
                                        @endif
                                    </h3>
                                    <p class="text-sm text-gray-500 mb-3">{{ $item->product->category->name }}</p>

                                    {{-- show flash sale price and original price if applicable --}}
                                    @if($item->flash_price !== null)
                                        <div class="flex items-center gap-2 mb-3">
                                            <span class="text-lg font-bold text-red-600">{{ number_format($item->flash_price, 0, ',', '.') }}₫</span>
                                            <span class="text-sm text-gray-500 line-through">{{ number_format($item->product->price, 0, ',', '.') }}₫</span>
                                        </div>
                                    @endif

                                    <div class="flex items-center justify-between">
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center border border-gray-200 rounded-lg">
                                            <button type="button" 
                                                    class="quantity-btn px-3 py-2 hover:bg-gray-50 transition-colors"
                                                    data-action="decrease"
                                                    data-cart-item-id="{{ $item->id }}"
                                                    data-current-quantity="{{ $item->quantity }}">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                </svg>
                                            </button>
                                            <input type="number" 
                                                   value="{{ $item->quantity }}" 
                                                   min="1" 
                                                   max="{{ $item->product->stock }}"
                                                   class="quantity-input w-16 text-center border-x border-gray-200 py-2 focus:outline-none"
                                                   data-cart-item-id="{{ $item->id }}"
                                                   readonly>
                                            <button type="button" 
                                                    class="quantity-btn px-3 py-2 hover:bg-gray-50 transition-colors"
                                                    data-action="increase"
                                                    data-cart-item-id="{{ $item->id }}"
                                                    data-current-quantity="{{ $item->quantity }}"
                                                    data-max-stock="{{ $item->product->stock }}">
                                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Price & Remove -->
                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <p class="text-sm text-gray-500">Thành tiền</p>
                                                @php
                                                    $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price;
                                                @endphp
                                                <p class="font-bold text-blue-600 item-total" data-cart-item-id="{{ $item->id }}">
                                                    {{ number_format($item->quantity * $unit, 0, ',', '.') }}₫
                                                </p>
                                            </div>
                                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <!-- Clear Cart Button -->
                    <div class="flex justify-end">
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-sm text-red-600 hover:text-red-700 font-medium"
                                    onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                                Xóa toàn bộ giỏ hàng
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 sticky top-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-2">Tóm tắt đơn hàng</h2>
                        <p class="text-sm text-gray-600 mb-6">
                            <span id="selectedCount">{{ $cartItems->count() }}</span> sản phẩm được chọn
                        </p>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Tạm tính</span>
                                <span class="font-semibold" id="subtotal">{{ number_format($subtotal, 0, ',', '.') }}₫</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Phí vận chuyển</span>
                                <span class="font-semibold" id="shipping">
                                    @if($shipping > 0)
                                        {{ number_format($shipping, 0, ',', '.') }}₫
                                    @else
                                        <span class="text-green-600">Miễn phí</span>
                                    @endif
                                </span>
                            </div>
                            @if($subtotal < 10000000)
                                <p class="text-xs text-gray-500 bg-blue-50 p-3 rounded-lg">
                                    Mua thêm {{ number_format(10000000 - $subtotal, 0, ',', '.') }}₫ để được miễn phí vận chuyển
                                </p>
                            @endif
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-bold text-gray-900">Tổng cộng</span>
                                    <span class="text-2xl font-bold text-blue-600" id="total">{{ number_format($total, 0, ',', '.') }}₫</span>
                                </div>
                            </div>
                        </div>

                        <form id="checkoutForm" action="{{ route('checkout.prepare') }}" method="POST">
                            @csrf
                            <input type="hidden" name="selected_items" id="selectedItemsInput">
                            <button type="submit"
                                    id="checkoutBtn"
                                    class="btn-primary w-full text-center block mb-3 transition-all duration-300">
                                Tiến hành thanh toán
                            </button>
                        </form>
                        <a href="{{ route('products.index') }}" class="btn-secondary w-full text-center block">
                            Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityButtons = document.querySelectorAll('.quantity-btn');
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    
    // Initialize: Calculate total for checked items
    updateCartSummary();
    
    // Select All functionality
    selectAllCheckbox.addEventListener('change', function() {
        itemCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateCartSummary();
    });
    
    // Individual checkbox change
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllState();
            updateCartSummary();
        });
    });
    
    // Update "Select All" checkbox state
    function updateSelectAllState() {
        const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(itemCheckboxes).some(cb => cb.checked);
        selectAllCheckbox.checked = allChecked;
        selectAllCheckbox.indeterminate = someChecked && !allChecked;
    }
    
    // Calculate and update cart summary
    function updateCartSummary() {
        let subtotal = 0;
        let selectedCount = 0;
        
        itemCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const price = parseFloat(checkbox.dataset.price);
                const quantity = parseInt(checkbox.dataset.quantity);
                subtotal += price * quantity;
                selectedCount++;
            }
        });
        
        // Calculate shipping (free if > 10M)
        const shipping = subtotal >= 10000000 ? 0 : 30000;
        const total = subtotal + shipping;
        
        // Update UI
        document.getElementById('subtotal').textContent = formatCurrency(subtotal);
        document.getElementById('shipping').innerHTML = shipping === 0 
            ? '<span class="text-green-600">Miễn phí</span>' 
            : formatCurrency(shipping);
        document.getElementById('total').textContent = formatCurrency(total);
        
        // Update selected count
        document.getElementById('selectedCount').textContent = selectedCount;
        
        // Update checkout button
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (selectedCount === 0) {
            checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
            checkoutBtn.setAttribute('disabled', 'disabled');
        } else {
            checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            checkoutBtn.removeAttribute('disabled');
        }
    }
    
    function formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + '₫';
    }
    
    // Quantity button handlers
    quantityButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const cartItemId = this.dataset.cartItemId;
            const input = document.querySelector(`.quantity-input[data-cart-item-id="${cartItemId}"]`);
            let currentQuantity = parseInt(input.value);
            const maxStock = parseInt(this.dataset.maxStock);
            
            let newQuantity = currentQuantity;
            
            if (action === 'increase' && currentQuantity < maxStock) {
                newQuantity = currentQuantity + 1;
            } else if (action === 'decrease' && currentQuantity > 1) {
                newQuantity = currentQuantity - 1;
            } else {
                return; // No change needed
            }
            
            // Update quantity via AJAX
            updateCartQuantity(cartItemId, newQuantity);
        });
    });
    
    // Checkout form submission
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            // Get all checked item IDs
            const selectedItems = [];
            itemCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    selectedItems.push(checkbox.dataset.itemId);
                }
            });
            
            // If no items selected, prevent submission
            if (selectedItems.length === 0) {
                e.preventDefault();
                alert('Vui lòng chọn ít nhất một sản phẩm để thanh toán!');
                return false;
            }
            
            // Set selected items to hidden input
            document.getElementById('selectedItemsInput').value = JSON.stringify(selectedItems);
        });
    }
    
    function updateCartQuantity(cartItemId, quantity) {
        fetch(`/cart/update/${cartItemId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update UI
                const input = document.querySelector(`.quantity-input[data-cart-item-id="${cartItemId}"]`);
                input.value = quantity;
                
                // Update item total
                const itemTotal = document.querySelector(`.item-total[data-cart-item-id="${cartItemId}"]`);
                itemTotal.textContent = data.itemTotal + '₫';
                
                // Update checkbox data-quantity
                const checkbox = document.querySelector(`.item-checkbox[data-item-id="${cartItemId}"]`);
                checkbox.dataset.quantity = quantity;
                
                // Recalculate cart summary
                updateCartSummary();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại!');
        });
    }
});
</script>
@endpush
