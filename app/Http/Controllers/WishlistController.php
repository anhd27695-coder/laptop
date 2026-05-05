<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $wishlists = auth()->user()->wishlists()->with('product.brand')->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle($productId)
    {
        $user = auth()->user();
        
        $wishlist = $user->wishlists()->where('product_id', $productId)->first();
        
        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Đã xóa khỏi danh sách yêu thích'
            ]);
        } else {
            $user->wishlists()->create([
                'product_id' => $productId
            ]);
            return response()->json([
                'success' => true,
                'action' => 'added',
                'message' => 'Đã thêm vào danh sách yêu thích'
            ]);
        }
    }

    public function remove(Request $request, $id)
    {
        $wishlist = auth()->user()->wishlists()->findOrFail($id);
        $wishlist->delete();

        // Check if request is AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa khỏi danh sách yêu thích!'
            ]);
        }

        return redirect()->route('wishlist.index')->with('success', 'Đã xóa khỏi danh sách yêu thích!');
    }
}
