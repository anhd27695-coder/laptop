<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart
     */
    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        // subtotal should respect flash price when available
        $subtotal = $cartItems->sum(function ($item) {
            $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price;
            return $item->quantity * $unit;
        });

        $shipping = $subtotal > 10000000 ? 0 : 50000; // Free shipping over 10M VND
        $total = $subtotal + $shipping;

        return view('cart.index', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request, Product $product)
    {
        // determine if this is a flash sale addition
        $flashSaleProductId = $request->input('flash_sale_product_id');
        $quantity = $request->input('quantity', 1);

        if ($flashSaleProductId) {
            $fsp = \App\Models\FlashSaleProduct::with('flashSale')->findOrFail($flashSaleProductId);
            // validate flash sale still active
            if (!$fsp->flashSale->isActive()) {
                return back()->with('error', 'Chương trình Flash Sale đã kết thúc!');
            }
            if ($fsp->remaining_stock < $quantity) {
                return back()->with('error', 'Số lượng Flash Sale không đủ!');
            }
            // treat stock check against flash quantity instead of regular product stock
            $stockLimit = $fsp->remaining_stock;
            $request->validate([
                'quantity' => 'integer|min:1|max:' . $stockLimit,
            ]);

            // look for existing cart item with same flash_sale_id (important to not mix with normal price)
            $cartItem = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->where('flash_sale_id', $fsp->flash_sale_id)
                ->first();

            if ($cartItem) {
                $newQuantity = $cartItem->quantity + $quantity;
                if ($newQuantity > $stockLimit) {
                    return back()->with('error', 'Số lượng vượt quá hạn mức Flash Sale!');
                }
                $cartItem->update(['quantity' => $newQuantity]);
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'flash_sale_id' => $fsp->flash_sale_id,
                    'flash_price' => $fsp->flash_price,
                ]);
            }

            return back()->with('success', 'Đã thêm sản phẩm Flash Sale vào giỏ hàng!');
        }

        // normal add-to-cart logic
        $available = $product->available_stock;
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $available,
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->whereNull('flash_sale_id')
            ->first();

        if ($cartItem) {
            // Update existing cart item
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($newQuantity > $available) {
                return back()->with('error', 'Số lượng vượt quá tồn kho!');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // Check ownership
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        // allow user to keep current quantity + increase up to available
        $maxQty = $cartItem->product->available_stock + $cartItem->quantity;
        if ($cartItem->flash_sale_id) {
            $fsp = \App\Models\FlashSaleProduct::where('flash_sale_id', $cartItem->flash_sale_id)
                        ->where('product_id', $cartItem->product_id)
                        ->first();
            if ($fsp) {
                // allow increment up to remaining (including what user already has in cart)
                $maxQty = min($maxQty, $fsp->remaining_stock + $cartItem->quantity);
            }
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $maxQty,
        ]);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        $unitPrice = $cartItem->flash_price !== null ? $cartItem->flash_price : $cartItem->product->price;
        $itemTotal = $cartItem->quantity * $unitPrice;

        // Calculate new cart totals
        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
        $subtotal = $cartItems->sum(function($item) {
            $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price;
            return $item->quantity * $unit;
        });
        $shipping = $subtotal > 10000000 ? 0 : 50000;
        $total = $subtotal + $shipping;

        return response()->json([
            'success' => true,
            'itemTotal' => number_format($itemTotal, 0, ',', '.'),
            'subtotal' => number_format($subtotal, 0, ',', '.'),
            'shipping' => number_format($shipping, 0, ',', '.'),
            'total' => number_format($total, 0, ',', '.'),
        ]);
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $cartItem)
    {
        // Check ownership
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    /**
     * Clear all items from cart
     */
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }
}
