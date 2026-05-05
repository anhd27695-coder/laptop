<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Admin\HandlesProductVariants;

class AdminProductController extends Controller
{
    use HandlesProductVariants;

    /**
     * Display a listing of products
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand_id', $request->brand);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->latest()->paginate(10);
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.index', compact('products', 'categories', 'brands'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('admin.products.create', compact('categories', 'brands'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
                'name' => 'required|string|max:255',
                'sku' => 'required|string|max:100|unique:products',
                'description' => 'nullable|string',
                'specifications' => 'nullable|string',
                'cpu' => 'nullable|string|max:255',
                'ram' => 'nullable|string|max:255',
                'storage' => 'nullable|string|max:255',
                'screen_size' => 'nullable|string|max:255',
                'graphics_card' => 'nullable|string|max:255',
                'operating_system' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:100',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0|lt:price',
                'stock' => 'required|integer|min:0',
                'warranty' => 'nullable|string|max:255',
                'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
            ]);

            // Generate slug
            $validated['slug'] = Str::slug($validated['name']);

            // Handle checkboxes
            $validated['is_active'] = $request->has('is_active');
            $validated['is_featured'] = $request->has('is_featured');
            $validated['is_new'] = $request->has('is_new');

            // Handle image upload
            if ($request->hasFile('main_image')) {
                $validated['main_image'] = $request->file('main_image')->store('products', 'public');
            }

            // Calculate discount percent
            if (!empty($validated['sale_price'])) {
                $validated['discount_percent'] = round((($validated['price'] - $validated['sale_price']) / $validated['price']) * 100);
            }

            Product::create($validated);

            return redirect()->route('admin.products.index')
                ->with('success', 'Sản phẩm đã được tạo thành công!');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        try {
            // Add validation for variants
            $rules = [
                'category_id' => 'required|exists:categories,id',
                'brand_id' => 'required|exists:brands,id',
                'name' => 'required|string|max:255',
                'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
                'description' => 'nullable|string',
                'specifications' => 'nullable|string',
                'cpu' => 'nullable|string|max:255',
                'ram' => 'nullable|string|max:255',
                'storage' => 'nullable|string|max:255',
                'screen_size' => 'nullable|string|max:255',
                'graphics_card' => 'nullable|string|max:255',
                'operating_system' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:100',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0|lt:price',
                'stock' => 'required|integer|min:0',
                'warranty' => 'nullable|string|max:255',
                'main_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Increased to 5MB
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string',
                'meta_keywords' => 'nullable|string',
                // Variant validation
                'variants.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'variants.*.stock' => 'nullable|integer|min:0',
                'variants.*.price' => 'nullable|numeric|min:0',
                'variants.*.sale_price' => 'nullable|numeric|min:0',
            ];

            $validated = $request->validate($rules);

            // Update slug if name changed
            if ($product->name !== $validated['name']) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            // Handle checkboxes
            $validated['is_active'] = $request->has('is_active');
            $validated['is_featured'] = $request->has('is_featured');
            $validated['is_new'] = $request->has('is_new');

            // Handle image upload
            if ($request->hasFile('main_image')) {
                // Delete old image
                if ($product->main_image) {
                    Storage::disk('public')->delete($product->main_image);
                }
                $validated['main_image'] = $request->file('main_image')->store('products', 'public');
            }

            // Handle gallery images upload
            if ($request->hasFile('gallery_images')) {
                foreach ($request->file('gallery_images') as $image) {
                    $path = $image->store('products', 'public');
                    $product->images()->create(['image_path' => $path]);
                }
            }

            // Calculate discount percent
            if (!empty($validated['sale_price'])) {
                $validated['discount_percent'] = round((($validated['price'] - $validated['sale_price']) / $validated['price']) * 100);
            } else {
                $validated['discount_percent'] = 0;
            }

            DB::transaction(function () use ($product, $validated, $request) {
                // Update product
                $product->update($validated);
                
                // Save variants
                $this->saveVariants($product, $request);
            });

            return back()->with('success', 'Sản phẩm đã được cập nhật thành công!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Product update error: ' . $e->getMessage());
            $msg = $e->getMessage();
            if (empty($msg)) {
                $msg = 'Lỗi không xác định. Vui lòng kiểm tra file log.';
            }
            return back()->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $msg);
        }
    }

    /**
     * Delete a product image
     */
    public function deleteImage($imageId)
    {
        try {
            $image = \App\Models\ProductImage::findOrFail($imageId);
            
            // Delete file from storage
            if ($image->image_path) {
                Storage::disk('public')->delete($image->image_path);
            }
            
            $image->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        // Delete image
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Sản phẩm đã được xóa thành công!');
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', 'Trạng thái sản phẩm đã được cập nhật!');
    }
}
