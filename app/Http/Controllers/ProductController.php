<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\UserProductView;
use App\Services\SmartProductSearch;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'reviews'])
            ->active()
            ->inStock();

        // Filter by Categories
        if ($request->has('categories')) {
            $query->whereIn('category_id', $request->categories);
        }

        // Filter by Brands
        if ($request->has('brands')) {
            $query->whereIn('brand_id', $request->brands);
        }

        // Filter by Price Range
        if ($request->has('price')) {
            $priceRange = explode('-', $request->price);
            if (count($priceRange) == 2) {
                $query->whereBetween('price', [(int)$priceRange[0], (int)$priceRange[1]]);
            } elseif ($request->price == '30000000-999999999') {
                 // Handle "Over 30M" case explicitly if needed, 
                 // though the explode logic covers it if the consistent format is used.
                 // The view passes "30000000-999999999" so the explode works fine.
            }
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'latest':
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        /** @var LengthAwarePaginator $products */
        $products = $query->paginate(12);

        return view('products.index', ['products' => $products->withQueryString()]);
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'reviews' => function($query) {
            $query->approved()->with('user');
        }, 'variants.images'])
            ->where('slug', $slug)
            ->firstOrFail();
        
        // Related products (same category)
        $relatedProducts = Product::with(['category', 'brand'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->take(4)
            ->get();
        
        // Accessories (cheaper products, could be same brand or accessories category)
        $accessories = Product::with(['category', 'brand'])
            ->where('id', '!=', $product->id)
            ->where('price', '<', $product->price * 0.3) // Accessories usually cheaper
            ->where(function($query) use ($product) {
                $query->where('brand_id', $product->brand_id)
                      ->orWhere('name', 'LIKE', '%chuột%')
                      ->orWhere('name', 'LIKE', '%bàn phím%')
                      ->orWhere('name', 'LIKE', '%tai nghe%')
                      ->orWhere('name', 'LIKE', '%balo%')
                      ->orWhere('name', 'LIKE', '%túi%')
                      ->orWhere('name', 'LIKE', '%sạc%')
                      ->orWhere('name', 'LIKE', '%cáp%');
            })
            ->active()
            ->inStock()
            ->take(4)
            ->get();
        
        // Check if user has purchased and received this product
        $hasPurchased = false;
        $recentlyViewedProducts = collect();

        if (auth()->check()) {
            $hasPurchased = \App\Models\Order::where('user_id', auth()->id())
                ->whereIn('status', ['delivered', 'completed']) // Allow reviews for delivered or completed orders
                ->whereHas('items', function($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->exists();

            UserProductView::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'product_id' => $product->id,
                ],
                ['viewed_at' => now()]
            );

            $recentIds = UserProductView::query()
                ->where('user_id', auth()->id())
                ->where('product_id', '!=', $product->id)
                ->orderByDesc('viewed_at')
                ->limit(5)
                ->pluck('product_id');

            if ($recentIds->isNotEmpty()) {
                $order = $recentIds->values()->all();
                $recentlyViewedProducts = Product::query()
                    ->whereIn('id', $recentIds)
                    ->active()
                    ->with(['category', 'brand'])
                    ->get()
                    ->sortBy(fn (Product $p) => array_search($p->id, $order, true))
                    ->values();
            }
        }

        return view('products.show', compact('product', 'relatedProducts', 'accessories', 'hasPurchased', 'recentlyViewedProducts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $products = Product::with(['category', 'brand'])
            ->where('category_id', $category->id)
            ->active()
            ->inStock()
            ->latest()
            ->paginate(12);
        
        return view('products.category', compact('category', 'products'));
    }

    public function brand($slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();
        
        $products = Product::with(['category', 'brand'])
            ->where('brand_id', $brand->id)
            ->active()
            ->inStock()
            ->latest()
            ->paginate(12);
        
        return view('products.brand', compact('brand', 'products'));
    }

    public function search(Request $request, SmartProductSearch $smartSearch)
    {
        $query = trim((string) $request->input('q', ''));

        $queryBuilder = Product::with(['category', 'brand'])->active();

        if ($query !== '') {
            $smartSearch->applySearchFilter($queryBuilder, $query);
        }

        /** @var LengthAwarePaginator $products */
        $products = $queryBuilder->latest()->paginate(12);

        return view('products.search', [
            'products' => $products->withQueryString(),
            'query' => $query,
        ]);
    }

    /**
     * Gợi ý tìm kiếm thời gian thực (AJAX).
     */
    public function searchSuggestions(Request $request, SmartProductSearch $smartSearch)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['products' => []]);
        }

        $products = $smartSearch->suggestions($q, 8);

        return response()->json([
            'products' => $products->map(function (Product $p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => $p->final_price,
                    'main_image' => $p->main_image ? asset('storage/' . $p->main_image) : null,
                    'brand' => $p->brand?->name,
                ];
            })->values(),
        ]);
    }
}
