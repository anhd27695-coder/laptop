<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    public function index()
    {
        // User statistics
        $userStats = [
            'total_users' => User::where('role', 'user')->count(),
            'new_users_this_month' => User::where('role', 'user')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->count(),
            'active_users' => User::where('role', 'user')
                ->whereHas('orders', function($q) {
                    $q->where('created_at', '>=', Carbon::now()->subDays(30));
                })
                ->count(),
        ];

        // Product statistics
        $productStats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'low_stock' => Product::where('stock', '>', 0)->where('stock', '<', 10)->count(),
        ];

        // Order statistics by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Revenue by category
        $revenueByCategory = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(function($q) {
                $q->where('orders.status', 'completed')
                  ->orWhere('orders.payment_status', 'paid');
            })
            ->select('categories.name', DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('revenue', 'desc')
            ->get();

        // Revenue by brand
        $revenueByBrand = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(function($q) {
                $q->where('orders.status', 'completed')
                  ->orWhere('orders.payment_status', 'paid');
            })
            ->select('brands.name', DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('brands.id', 'brands.name')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        // Orders by payment method
        $ordersByPayment = Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })
            ->select('payment_method', DB::raw('count(*) as total'))
            ->groupBy('payment_method')
            ->get()
            ->pluck('total', 'payment_method');

        // Daily orders last 7 days
        $dailyOrders = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Order::whereDate('created_at', $date->toDateString())->count();
            $dailyOrders[] = [
                'date' => $date->format('d/m'),
                'count' => $count
            ];
        }

        return view('admin.statistics.index', compact(
            'userStats',
            'productStats',
            'ordersByStatus',
            'revenueByCategory',
            'revenueByBrand',
            'ordersByPayment',
            'dailyOrders'
        ));
    }
}
