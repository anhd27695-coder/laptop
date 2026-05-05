<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// API cho chatbot
Route::get('/products', function () {
    $products = Product::with(['category', 'brand', 'images'])
        ->where('is_active', true)
        ->get()
        ->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'sku' => $product->sku,
                'description' => $product->description,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'stock' => $product->stock,
                'category' => $product->category ? $product->category->name : null,
                'brand' => $product->brand ? $product->brand->name : null,
                'cpu' => $product->cpu,
                'ram' => $product->ram,
                'storage' => $product->storage,
                'screen_size' => $product->screen_size,
                'graphics_card' => $product->graphics_card,
                'operating_system' => $product->operating_system,
                'color' => $product->color,
                'warranty' => $product->warranty,
                'is_featured' => $product->is_featured,
                'is_new' => $product->is_new,
                'main_image' => $product->main_image,
                'images' => $product->images->pluck('image_path'),
                'url' => route('products.show', $product->slug),
            ];
        });

    return response()->json($products);
});

Route::get('/categories', function () {
    $categories = Category::withCount('products')
        ->get()
        ->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'products_count' => $category->products_count,
            ];
        });

    return response()->json($categories);
});

Route::get('/brands', function () {
    $brands = Brand::withCount('products')
        ->get()
        ->map(function ($brand) {
            return [
                'id' => $brand->id,
                'name' => $brand->name,
                'slug' => $brand->slug,
                'products_count' => $brand->products_count,
            ];
        });

    return response()->json($brands);
});

// Shipping API
use App\Http\Controllers\ShippingController;

Route::get('/shipping/autocomplete', [ShippingController::class, 'autocompleteAddress']);
Route::post('/shipping/calculate-distance-fee', [ShippingController::class, 'calculateDistanceFee']);

