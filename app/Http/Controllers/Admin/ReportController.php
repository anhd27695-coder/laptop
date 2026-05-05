<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function revenue(Request $request)
    {
        $period = $request->get('period', 'month'); // day, week, month, year
        $year = $request->get('year', date('Y'));
        $month = $request->get('month', date('m'));

        // Revenue by period
        if ($period === 'day') {
            $data = $this->getDailyRevenue($year, $month);
        } elseif ($period === 'week') {
            $data = $this->getWeeklyRevenue($year);
        } elseif ($period === 'month') {
            $data = $this->getMonthlyRevenue($year);
        } else {
            $data = $this->getYearlyRevenue();
        }

        // Summary statistics - Calculate revenue from completed orders or paid orders
        $stats = [
            'total_revenue' => Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })->sum('total'),
            'total_orders' => Order::count(),
            'completed_orders' => Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
            'average_order_value' => Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })->avg('total'),
        ];

        // This month vs last month
        $thisMonth = Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total');

        $lastMonth = Order::where(function($q) {
                $q->where('status', 'completed')
                  ->orWhere('payment_status', 'paid');
            })
            ->whereMonth('created_at', date('m', strtotime('-1 month')))
            ->whereYear('created_at', date('Y', strtotime('-1 month')))
            ->sum('total');

        $stats['month_growth'] = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : 0;

        // Top selling products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where(function($q) {
                $q->where('orders.status', 'completed')
                  ->orWhere('orders.payment_status', 'paid');
            })
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('revenue', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.revenue', compact('data', 'stats', 'topProducts', 'period', 'year', 'month'));
    }

    private function getDailyRevenue($year, $month)
    {
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $data = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $revenue = Order::where(function($q) {
                    $q->where('status', 'completed')
                      ->orWhere('payment_status', 'paid');
                })
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->whereDay('created_at', $day)
                ->sum('total');

            $data[] = [
                'label' => $day,
                'value' => $revenue
            ];
        }

        return $data;
    }

    private function getWeeklyRevenue($year)
    {
        $data = [];
        
        for ($week = 1; $week <= 52; $week++) {
            $revenue = Order::where(function($q) {
                    $q->where('status', 'completed')
                      ->orWhere('payment_status', 'paid');
                })
                ->whereYear('created_at', $year)
                ->whereBetween('created_at', [
                    Carbon::now()->setISODate($year, $week)->startOfWeek(),
                    Carbon::now()->setISODate($year, $week)->endOfWeek()
                ])
                ->sum('total');

            $data[] = [
                'label' => 'T' . $week,
                'value' => $revenue
            ];
        }

        return $data;
    }

    private function getMonthlyRevenue($year)
    {
        $data = [];
        $months = ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'];

        for ($month = 1; $month <= 12; $month++) {
            $revenue = Order::where(function($q) {
                    $q->where('status', 'completed')
                      ->orWhere('payment_status', 'paid');
                })
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->sum('total');

            $data[] = [
                'label' => $months[$month - 1],
                'value' => $revenue
            ];
        }

        return $data;
    }

    private function getYearlyRevenue()
    {
        $data = [];
        $currentYear = date('Y');

        for ($year = $currentYear - 4; $year <= $currentYear; $year++) {
            $revenue = Order::where(function($q) {
                    $q->where('status', 'completed')
                      ->orWhere('payment_status', 'paid');
                })
                ->whereYear('created_at', $year)
                ->sum('total');

            $data[] = [
                'label' => $year,
                'value' => $revenue
            ];
        }

        return $data;
    }
}
