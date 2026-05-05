<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductVariantController extends Controller
{
    public function index($productId)
    {
        $product = Product::with('variants.images')->findOrFail($productId);
        return view('admin.products.variants.index', compact('product'));
    }

    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        
        // Danh sách màu phổ biến
        $commonColors = [
            ['name' => 'Đen', 'code' => '#000000'],
            ['name' => 'Trắng', 'code' => '#FFFFFF'],
            ['name' => 'Xám', 'code' => '#9CA3AF'],
            ['name' => 'Bạc', 'code' => '#C0C0C0'],
            ['name' => 'Vàng', 'code' => '#FCD34D'],
            ['name' => 'Đỏ', 'code' => '#EF4444'],
            ['name' => 'Xanh dương', 'code' => '#3B82F6'],
            ['name' => 'Xanh lá', 'code' => '#10B981'],
            ['name' => 'Hồng', 'code' => '#EC4899'],
            ['name' => 'Tím', 'code' => '#8B5CF6'],
            ['name' => 'Cam', 'code' => '#F97316'],
            ['name' => 'Nâu', 'code' => '#92400E'],
        ];
        
        return view('admin.products.variants.create', compact('product', 'commonColors'));
    }

    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        $validated = $request->validate([
            'color_name' => 'required|string|max:255',
            'color_code' => 'required|string|max:7',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Upload main image
        if ($request->hasFile('main_image')) {
            $validated['main_image'] = $request->file('main_image')->store('products', 'public');
        }
        
        // Create variant
        $variant = $product->variants()->create([
            'color_name' => $validated['color_name'],
            'color_code' => $validated['color_code'],
            'main_image' => $validated['main_image'] ?? null,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'],
            'stock' => $validated['stock'],
            'sku' => $validated['sku'] ?? ($product->sku . '-' . strtoupper(substr($validated['color_name'], 0, 3))),
            'is_active' => true,
        ]);
        
        // Upload gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductVariantImage::create([
                    'variant_id' => $variant->id,
                    'image_path' => $path,
                    'sort_order' => $index,
                ]);
            }
        }
        
        return redirect()
            ->route('admin.products.variants.index', $productId)
            ->with('success', 'Đã thêm variant màu ' . $validated['color_name']);
    }

    public function edit($productId, $variantId)
    {
        $product = Product::findOrFail($productId);
        $variant = ProductVariant::with('images')->findOrFail($variantId);
        
        $commonColors = [
            ['name' => 'Đen', 'code' => '#000000'],
            ['name' => 'Trắng', 'code' => '#FFFFFF'],
            ['name' => 'Xám', 'code' => '#9CA3AF'],
            ['name' => 'Bạc', 'code' => '#C0C0C0'],
            ['name' => 'Vàng', 'code' => '#FCD34D'],
            ['name' => 'Đỏ', 'code' => '#EF4444'],
            ['name' => 'Xanh dương', 'code' => '#3B82F6'],
            ['name' => 'Xanh lá', 'code' => '#10B981'],
            ['name' => 'Hồng', 'code' => '#EC4899'],
            ['name' => 'Tím', 'code' => '#8B5CF6'],
            ['name' => 'Cam', 'code' => '#F97316'],
            ['name' => 'Nâu', 'code' => '#92400E'],
        ];
        
        return view('admin.products.variants.edit', compact('product', 'variant', 'commonColors'));
    }

    public function update(Request $request, $productId, $variantId)
    {
        $variant = ProductVariant::findOrFail($variantId);
        
        $validated = $request->validate([
            'color_name' => 'required|string|max:255',
            'color_code' => 'required|string|max:7',
            'price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:255',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Upload new main image if provided
        if ($request->hasFile('main_image')) {
            // Delete old image
            if ($variant->main_image) {
                Storage::disk('public')->delete($variant->main_image);
            }
            $validated['main_image'] = $request->file('main_image')->store('products', 'public');
        }
        
        // Update variant
        $variant->update([
            'color_name' => $validated['color_name'],
            'color_code' => $validated['color_code'],
            'main_image' => $validated['main_image'] ?? $variant->main_image,
            'price' => $validated['price'],
            'sale_price' => $validated['sale_price'],
            'stock' => $validated['stock'],
            'sku' => $validated['sku'],
        ]);
        
        // Upload new gallery images if provided
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductVariantImage::create([
                    'variant_id' => $variant->id,
                    'image_path' => $path,
                    'sort_order' => $variant->images()->count() + $index,
                ]);
            }
        }
        
        return redirect()
            ->route('admin.products.variants.index', $productId)
            ->with('success', 'Đã cập nhật variant màu ' . $validated['color_name']);
    }

    public function destroy($productId, $variantId)
    {
        $variant = ProductVariant::findOrFail($variantId);
        
        // Delete images
        if ($variant->main_image) {
            Storage::disk('public')->delete($variant->main_image);
        }
        
        foreach ($variant->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $variant->delete();
        
        return redirect()
            ->route('admin.products.variants.index', $productId)
            ->with('success', 'Đã xóa variant');
    }

    public function deleteImage($imageId)
    {
        $image = ProductVariantImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        
        return response()->json(['success' => true]);
    }
}
