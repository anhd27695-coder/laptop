<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products
        $featuredProducts = Product::with(['category', 'brand'])
            ->active()
            ->featured()
            ->inStock()
            ->take(8)
            ->get();

        // Get new products
        $newProducts = Product::with(['category', 'brand'])
            ->active()
            ->new()
            ->inStock()
            ->take(8)
            ->get();

        // Get categories
        $categories = Category::where('is_active', true)->get();

        // Get brands
        $brands = Brand::where('is_active', true)->take(6)->get();

        // Get flash sale products (products with discount)
        $flashSaleProducts = Product::with(['category', 'brand', 'images'])
            ->active()
            ->inStock()
            ->whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'price')
            ->orderBy('discount_percent', 'desc')
            ->take(4)
            ->get();

        // Get best sellers (top 5 products by total quantity sold)
        $bestSellers = Product::with(['category', 'brand'])
            ->active()
            ->inStock()
            ->select('products.*')
            ->addSelect(DB::raw('COALESCE((SELECT SUM(order_items.quantity) FROM order_items WHERE order_items.product_id = products.id), 0) as total_sold'))
            ->orderByDesc(DB::raw('COALESCE((SELECT SUM(order_items.quantity) FROM order_items WHERE order_items.product_id = products.id), 0)'))
            ->take(5)
            ->get();

        return view('home', compact('featuredProducts', 'newProducts', 'categories', 'brands', 'flashSaleProducts', 'bestSellers'));
    }
}
