{{-- Product Variants Manager --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900">Biến thể màu sắc</h3>
        <button type="button" onclick="addVariantRow()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Thêm màu</span>
        </button>
    </div>

    <div id="variantsContainer" class="space-y-4">
        {{-- Existing variants will be loaded here --}}
        @if(isset($product) && $product->variants->count() > 0)
            @foreach($product->variants as $index => $variant)
                <div class="variant-row border border-gray-200 rounded-lg p-4" data-variant-id="{{ $variant->id }}">
                    <div class="grid grid-cols-12 gap-4 items-start">
                        {{-- Color Picker --}}
                        <div class="col-span-4 min-w-0">
                            <label class="block text-xs font-medium text-gray-700 mb-2">Màu</label>
                            <div class="flex gap-2">
                                <div class="w-10 h-10 rounded-lg border border-gray-300 overflow-hidden flex-shrink-0 relative">
                                    <input type="color" 
                                           name="variants[{{ $index }}][color_code]" 
                                           value="{{ $variant->color_code }}"
                                           class="absolute -top-2 -left-2 w-14 h-14 p-0 border-0 cursor-pointer">
                                </div>
                                <input type="text" 
                                       name="variants[{{ $index }}][color_name]" 
                                       value="{{ $variant->color_name }}"
                                       placeholder="Tên màu"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="col-span-2 min-w-0">
                            <label class="block text-xs font-medium text-gray-700 mb-2">Giá gốc</label>
                            <input type="number" 
                                   name="variants[{{ $index }}][price]" 
                                   value="{{ $variant->price }}"
                                   placeholder="Để trống = giá SP"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>

                        {{-- Sale Price --}}
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-2">Giá sale</label>
                            <input type="number" 
                                   name="variants[{{ $index }}][sale_price]" 
                                   value="{{ $variant->sale_price }}"
                                   placeholder="Giá khuyến mãi"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>

                        {{-- Stock --}}
                        <div class="col-span-1">
                            <label class="block text-xs font-medium text-gray-700 mb-2">Tồn kho</label>
                            <input type="number" 
                                   name="variants[{{ $index }}][stock]" 
                                   value="{{ $variant->stock }}"
                                   placeholder="Số lượng"
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        </div>

                        {{-- Image --}}
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-700 mb-2">Ảnh</label>
                            <input type="file" 
                                   name="variants[{{ $index }}][image]" 
                                   accept="image/*"
                                   class="block w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @if($variant->main_image)
                                <img src="{{ asset('storage/' . $variant->main_image) }}" class="mt-2 w-16 h-16 object-cover rounded border">
                            @endif
                        </div>

                        {{-- Delete Button --}}
                        <div class="col-span-1 flex items-end">
                            <button type="button" onclick="removeVariantRow(this)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variant->id }}">
                </div>
            @endforeach
        @endif
    </div>

    <p class="text-xs text-gray-500 mt-4">
        💡 Mỗi màu sẽ có giá, tồn kho và ảnh riêng. Để trống giá nếu muốn dùng giá sản phẩm chính.
    </p>
</div>

{{-- Variant Row Template --}}
<template id="variantRowTemplate">
    <div class="variant-row border border-gray-200 rounded-lg p-4">
        <div class="grid grid-cols-12 gap-4 items-start">
            {{-- Color Picker --}}
            <div class="col-span-4 min-w-0">
                <label class="block text-xs font-medium text-gray-700 mb-2">Màu</label>
                <div class="flex gap-2">
                    <div class="w-10 h-10 rounded-lg border border-gray-300 overflow-hidden flex-shrink-0 relative">
                        <input type="color" 
                               name="variants[INDEX][color_code]" 
                               value="#000000"
                               class="absolute -top-2 -left-2 w-14 h-14 p-0 border-0 cursor-pointer">
                    </div>
                    <input type="text" 
                           name="variants[INDEX][color_name]" 
                           placeholder="Tên màu"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                </div>
            </div>

            {{-- Price --}}
            <div class="col-span-2 min-w-0">
                <label class="block text-xs font-medium text-gray-700 mb-2">Giá gốc</label>
                <input type="number" 
                       name="variants[INDEX][price]" 
                       placeholder="Để trống = giá SP"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            {{-- Sale Price --}}
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-2">Giá sale</label>
                <input type="number" 
                       name="variants[INDEX][sale_price]" 
                       placeholder="Giá khuyến mãi"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            {{-- Stock --}}
            <div class="col-span-1">
                <label class="block text-xs font-medium text-gray-700 mb-2">Tồn kho</label>
                <input type="number" 
                       name="variants[INDEX][stock]" 
                       placeholder="Số lượng"
                       required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            {{-- Image --}}
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-2">Ảnh</label>
                <input type="file" 
                       name="variants[INDEX][image]" 
                       accept="image/*"
                       class="block w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            {{-- Delete Button --}}
            <div class="col-span-1 flex items-end">
                <button type="button" onclick="removeVariantRow(this)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
let variantIndex = {{ isset($product) ? $product->variants->count() : 0 }};

function addVariantRow() {
    const template = document.getElementById('variantRowTemplate');
    const container = document.getElementById('variantsContainer');
    
    // Clone template
    const clone = template.content.cloneNode(true);
    
    // Replace INDEX with actual index
    const html = clone.querySelector('.variant-row').outerHTML.replace(/INDEX/g, variantIndex);
    
    // Add to container
    container.insertAdjacentHTML('beforeend', html);
    
    variantIndex++;
}

function removeVariantRow(button) {
    const row = button.closest('.variant-row');
    const variantId = row.dataset.variantId;
    
    if (variantId) {
        // If it's an existing variant, mark for deletion
        if (confirm('Bạn có chắc muốn xóa variant này?')) {
            // Add hidden input to mark for deletion to the main container (not the row being hidden)
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'delete_variants[]';
            input.value = variantId;
            document.getElementById('variantsContainer').appendChild(input);
            
            // Disable all inputs in the row to prevent validation issues and exclude from submission
            const inputs = row.querySelectorAll('input, select, textarea');
            inputs.forEach(el => el.disabled = true);

            row.style.display = 'none';
        }
    } else {
        // If it's a new variant, just remove the row
        row.remove();
    }
}

// Quick color presets
const colorPresets = [
    {name: 'Đen', code: '#000000'},
    {name: 'Trắng', code: '#FFFFFF'},
    {name: 'Xám', code: '#9CA3AF'},
    {name: 'Bạc', code: '#C0C0C0'},
    {name: 'Vàng', code: '#FCD34D'},
    {name: 'Đỏ', code: '#EF4444'},
    {name: 'Xanh dương', code: '#3B82F6'},
    {name: 'Xanh lá', code: '#10B981'},
    {name: 'Hồng', code: '#EC4899'},
    {name: 'Tím', code: '#8B5CF6'},
];
</script>
