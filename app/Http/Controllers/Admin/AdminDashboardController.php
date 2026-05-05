<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_users' => User::where('role', 'user')->count(),
            'total_reviews' => Review::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),
        ];

        // Revenue
        $stats['total_revenue'] = Order::where('status', 'completed')->sum('total');
        $stats['monthly_revenue'] = Order::where('status', 'completed')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total');

        // Recent orders
        $recent_orders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Top products
        $top_products = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        // Low stock products
        $low_stock = Product::where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products', 'low_stock'));
    }
}
