<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\FlashSaleProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class AdminFlashSaleController extends Controller
{
    public function index(): View
    {
        $flashSales = FlashSale::with('products')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.flash-sales.index', compact('flashSales'));
    }

    public function create(): View
    {
        return view('admin.flash-sales.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
            'max_discount_percentage' => 'required|integer|min:5|max:100',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('banner_image')) {
            $path = $request->file('banner_image')->store('flash-sales', 'public');
            $validated['banner_image'] = $path;
        }

        $flashSale = FlashSale::create($validated);

        return redirect()->route('admin.flash-sales.show', $flashSale->id)
                        ->with('success', 'Flash Sale tạo thành công!');
    }

    public function show(FlashSale $flashSale): View
    {
        $flashSale->load(['products.product']);
        
        return view('admin.flash-sales.show', compact('flashSale'));
    }

    public function edit(FlashSale $flashSale): View
    {
        return view('admin.flash-sales.edit', compact('flashSale'));
    }

    public function update(Request $request, FlashSale $flashSale): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'max_discount_percentage' => 'required|integer|min:5|max:100',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('banner_image')) {
            $path = $request->file('banner_image')->store('flash-sales', 'public');
            $validated['banner_image'] = $path;
        }

        $flashSale->update($validated);

        return redirect()->route('admin.flash-sales.show', $flashSale->id)
                        ->with('success', 'Flash Sale cập nhật thành công!');
    }

    public function destroy(FlashSale $flashSale): RedirectResponse
    {
        $flashSale->delete();

        return redirect()->route('admin.flash-sales.index')
                        ->with('success', 'Flash Sale đã xóa!');
    }

    // Thêm sản phẩm vào flash sale
    public function addProduct(Request $request, FlashSale $flashSale): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'original_price' => 'required|numeric|min:0',
            'flash_price' => 'required|numeric|min:0|lt:original_price',
            'stock_quantity' => 'required|integer|min:1',
            'priority' => 'integer|min:0|max:999',
        ]);

        // Tính discount percentage
        $discount = (($validated['original_price'] - $validated['flash_price']) / $validated['original_price']) * 100;

        // Kiểm tra xem sản phẩm đã có trong flash sale này chưa
        if ($flashSale->products()->where('product_id', $validated['product_id'])->exists()) {
            return redirect()->back()->with('error', 'Sản phẩm này đã có trong Flash Sale!');
        }

        $validated['discount_percentage'] = (int) $discount;
        $validated['is_active'] = true;

        $flashSale->products()->create($validated);

        return redirect()->back()->with('success', 'Sản phẩm đã thêm vào Flash Sale!');
    }

    // Cập nhật sản phẩm trong flash sale
    public function updateProduct(Request $request, FlashSale $flashSale, FlashSaleProduct $flashSaleProduct): RedirectResponse
    {
        $validated = $request->validate([
            'flash_price' => 'required|numeric|min:0|lt:' . $flashSaleProduct->original_price,
            'stock_quantity' => 'required|integer|min:1',
            'priority' => 'integer|min:0|max:999',
            'is_active' => 'boolean',
        ]);

        $discount = (($flashSaleProduct->original_price - $validated['flash_price']) / $flashSaleProduct->original_price) * 100;
        $validated['discount_percentage'] = (int) $discount;

        $flashSaleProduct->update($validated);

        return redirect()->route('admin.flash-sales.show', $flashSale)
                        ->with('success', 'Sản phẩm đã cập nhật!');
    }

    // Xóa sản phẩm khỏi flash sale
    public function removeProduct(FlashSale $flashSale, FlashSaleProduct $flashSaleProduct): RedirectResponse
    {
        $flashSaleProduct->delete();

        return redirect()->route('admin.flash-sales.show', $flashSale)
                        ->with('success', 'Sản phẩm đã xóa khỏi Flash Sale!');
    }

    // Quản lý số lượng bán
    public function updateSoldQuantity(Request $request, FlashSale $flashSale, FlashSaleProduct $flashSaleProduct): RedirectResponse
    {
        $validated = $request->validate([
            'sold_quantity' => 'required|integer|min:0|max:' . $flashSaleProduct->stock_quantity,
        ]);

        $flashSaleProduct->update($validated);

        return redirect()->route('admin.flash-sales.show', $flashSale)
                        ->with('success', 'Số lượng bán đã cập nhật!');
    }

    // API để lấy dữ liệu flash sale hiện tại
    public function getActive()
    {
        $flashSale = FlashSale::inProgress()
            ->with(['products' => function ($query) {
                $query->where('is_active', true)
                      ->orderBy('priority', 'desc')
                      ->with('product');
            }])
            ->first();

        if (!$flashSale) {
            return response()->json(null, 404);
        }

        return response()->json([
            'id' => $flashSale->id,
            'name' => $flashSale->name,
            'description' => $flashSale->description,
            'banner_image' => $flashSale->banner_image,
            'start_at' => $flashSale->start_at,
            'end_at' => $flashSale->end_at,
            'status' => $flashSale->status,
            'time_remaining' => $flashSale->time_remaining,
            'total_sales' => $flashSale->total_sales,
            'products' => $flashSale->activeProducts->map(function ($fp) {
                return [
                    'id' => $fp->id,
                    'product' => [
                        'id' => $fp->product->id,
                        'name' => $fp->product->name,
                        'main_image' => $fp->product->main_image,
                    ],
                    'original_price' => $fp->original_price,
                    'flash_price' => $fp->flash_price,
                    'discount_percentage' => $fp->discount_percentage,
                    'remaining_stock' => $fp->remaining_stock,
                    'sold_quantity' => $fp->sold_quantity,
                    'stock_percentage' => $fp->stock_percentage,
                    'is_out_of_stock' => $fp->is_out_of_stock,
                ];
            }),
        ]);
    }
}
