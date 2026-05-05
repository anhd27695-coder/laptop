@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('header_title', 'Sửa sản phẩm')
@section('header_subtitle', 'Cập nhật thông tin sản phẩm')

@section('content')
<div class="p-6">
    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <strong>Có lỗi xảy ra:</strong>
            </div>
            <ul class="list-disc list-inside ml-7">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Basic Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông tin cơ bản</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tên sản phẩm *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                                   class="input-field @error('name') border-red-500 @enderror" 
                                   required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">SKU *</label>
                                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" 
                                       class="input-field @error('sku') border-red-500 @enderror" 
                                       required>
                                @error('sku')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Màu sắc</label>
                                <input type="text" name="color" value="{{ old('color', $product->color) }}" 
                                       class="input-field" 
                                       placeholder="VD: Xám, Bạc, Đen">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                            <textarea name="description" rows="4" 
                                      class="input-field">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Giá & Kho</h3>
                    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giá gốc *</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" 
                                   class="input-field @error('price') border-red-500 @enderror" 
                                   min="0" step="1000" required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Giá khuyến mãi</label>
                            <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" 
                                   class="input-field" 
                                   min="0" step="1000">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Số lượng *</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" 
                                   class="input-field @error('stock') border-red-500 @enderror" 
                                   min="0" required>
                            @error('stock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Specifications --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thông số kỹ thuật</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CPU</label>
                            <input type="text" name="cpu" value="{{ old('cpu', $product->cpu) }}" 
                                   class="input-field" 
                                   placeholder="VD: Intel Core i5-12450H">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">RAM</label>
                            <input type="text" name="ram" value="{{ old('ram', $product->ram) }}" 
                                   class="input-field" 
                                   placeholder="VD: 8GB DDR4">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ổ cứng</label>
                            <input type="text" name="storage" value="{{ old('storage', $product->storage) }}" 
                                   class="input-field" 
                                   placeholder="VD: 512GB SSD">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Màn hình</label>
                            <input type="text" name="screen_size" value="{{ old('screen_size', $product->screen_size) }}" 
                                   class="input-field" 
                                   placeholder="VD: 15.6 inch FHD">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Card đồ họa</label>
                            <input type="text" name="graphics_card" value="{{ old('graphics_card', $product->graphics_card) }}" 
                                   class="input-field" 
                                   placeholder="VD: NVIDIA GTX 1650">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hệ điều hành</label>
                            <input type="text" name="operating_system" value="{{ old('operating_system', $product->operating_system) }}" 
                                   class="input-field" 
                                   placeholder="VD: Windows 11">
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bảo hành</label>
                            <input type="text" name="warranty" value="{{ old('warranty', $product->warranty) }}" 
                                   class="input-field" 
                                   placeholder="VD: 24 tháng">
                        </div>
                    </div>
                </div>

                {{-- Product Variants Manager --}}
                @include('admin.products.partials.variant-manager')
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Categories & Brand --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Phân loại</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Danh mục *</label>
                            <select name="category_id" class="input-field @error('category_id') border-red-500 @enderror" required>
                                <option value="">Chọn danh mục</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Thương hiệu *</label>
                            <select name="brand_id" class="input-field @error('brand_id') border-red-500 @enderror" required>
                                <option value="">Chọn thương hiệu</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Image --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Hình ảnh chính</h3>
                    
                    @if($product->main_image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $product->main_image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full rounded-lg"
                                 onerror="this.src='https://placehold.co/400x400?text=Current+Image'">
                            <p class="mt-2 text-xs text-gray-500">Hình ảnh hiện tại</p>
                        </div>
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Thay đổi hình ảnh chính</label>
                        <input type="file" name="main_image" accept="image/*" 
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-gray-500">PNG, JPG, GIF tối đa 2MB</p>
                    </div>
                </div>

                {{-- Gallery Images --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Thư viện ảnh</h3>
                    
                    {{-- Existing Images --}}
                    @if($product->images->count() > 0)
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            @foreach($product->images as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full aspect-square object-cover rounded-lg">
                                    <button type="button" 
                                            onclick="deleteImage({{ $image->id }})"
                                            class="absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    {{-- Upload New Images --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Thêm ảnh mới</label>
                        <input type="file" name="gallery_images[]" accept="image/*" multiple
                               id="galleryInput"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-xs text-gray-500">Chọn nhiều ảnh (PNG, JPG, GIF tối đa 2MB/ảnh)</p>
                    </div>
                    
                    {{-- Preview New Images --}}
                    <div id="imagePreview" class="grid grid-cols-3 gap-3 mt-4 hidden"></div>
                </div>

                {{-- Status --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Trạng thái</h3>
                    
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Đang bán</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Sản phẩm nổi bật</span>
                        </label>

                        <label class="flex items-center">
                            <input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new) ? 'checked' : '' }} 
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-700">Sản phẩm mới</span>
                        </label>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-3">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Cập nhật</span>
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                        Hủy
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>




@push('scripts')
<script>
// Preview gallery images
const galleryInput = document.getElementById('galleryInput');
if (galleryInput) {
    galleryInput.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        if (this.files.length > 0) {
            preview.classList.remove('hidden');
            Array.from(this.files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'relative';
                    div.innerHTML = `
                        <img src="${e.target.result}" class="w-full aspect-square object-cover rounded-lg border-2 border-blue-200">
                        <div class="absolute bottom-2 left-2 bg-black/60 text-white px-2 py-1 rounded text-xs">Mới</div>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        } else {
            preview.classList.add('hidden');
        }
    });
}

// Delete image function
function deleteImage(imageId) {
    if (!confirm('Bạn có chắc muốn xóa ảnh này?')) return;
    
    fetch(`/admin/products/images/${imageId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            location.reload();
        }
    })
    .catch(e => alert('Lỗi khi xóa ảnh'));
}
</script>
@endpush

@endsection
