<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserProductView;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserProfileStatsService
{
    public function statsForUser(User $user, int $recentViewedLimit = 6): array
    {
        $successfulStatuses = ['delivered', 'completed'];

        $ordersQuery = Order::query()->where('user_id', $user->id);
        $successfulOrdersQuery = (clone $ordersQuery)->whereIn('status', $successfulStatuses);

        $totalOrders = (clone $ordersQuery)->count();
        $totalSpent = (float) $successfulOrdersQuery->sum('total');

        $successfulOrderIds = (clone $successfulOrdersQuery)->pluck('id');
        $totalProductsBought = 0;
        if ($successfulOrderIds->isNotEmpty()) {
            $totalProductsBought = (int) OrderItem::whereIn('order_id', $successfulOrderIds)->sum('quantity');
        }

        // Top category / brand by purchased quantity
        $topCategory = null;
        $topBrand = null;
        if ($successfulOrderIds->isNotEmpty()) {
            $topCategory = DB::table('order_items')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->join('categories', 'categories.id', '=', 'products.category_id')
                ->whereIn('order_items.order_id', $successfulOrderIds)
                ->select('categories.id', 'categories.name', DB::raw('SUM(order_items.quantity) as qty'))
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('qty')
                ->first();

            $topBrand = DB::table('order_items')
                ->join('products', 'products.id', '=', 'order_items.product_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->whereIn('order_items.order_id', $successfulOrderIds)
                ->select('brands.id', 'brands.name', DB::raw('SUM(order_items.quantity) as qty'))
                ->groupBy('brands.id', 'brands.name')
                ->orderByDesc('qty')
                ->first();
        }

        $recentViewedProducts = $this->recentlyViewedProducts($user->id, $recentViewedLimit);

        $tier = $this->tierFromTotalSpent($totalSpent);
        $tierBenefits = $this->tierBenefits($tier);

        $personalized = $this->personalizedMessages($totalSpent, $topCategory?->name, $topBrand?->name, $tier);

        return [
            'total_orders' => $totalOrders,
            'total_spent' => $totalSpent,
            'total_products_bought' => $totalProductsBought,
            'login_count' => (int) ($user->login_count ?? 0),
            'last_login_at' => $user->last_login_at,
            'top_category' => $topCategory,
            'top_brand' => $topBrand,
            'recently_viewed_products' => $recentViewedProducts,
            'tier' => $tier,
            'tier_benefits' => $tierBenefits,
            'personalized_messages' => $personalized,
        ];
    }

    public function revenueTrendForUser(User $user, int $months = 6): array
    {
        $successfulStatuses = ['delivered', 'completed'];

        $start = now()->startOfMonth()->subMonths($months - 1);

        $rows = Order::query()
            ->where('user_id', $user->id)
            ->whereIn('status', $successfulStatuses)
            ->where('created_at', '>=', $start)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(total) as revenue")
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $map = $rows->pluck('revenue', 'ym');
        $labels = [];
        $data = [];

        for ($i = 0; $i < $months; $i++) {
            $ym = $start->copy()->addMonths($i)->format('Y-m');
            $labels[] = $ym;
            $data[] = (float) ($map[$ym] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    public function segmentFromStats(array $stats): string
    {
        $spent = (float) ($stats['total_spent'] ?? 0);
        $orders = (int) ($stats['total_orders'] ?? 0);
        $logins = (int) ($stats['login_count'] ?? 0);
        $lastLogin = $stats['last_login_at'] ?? null;

        if ($spent >= 30000000 || (($stats['tier'] ?? '') === 'Gold')) {
            return 'VIP';
        }

        if ($lastLogin && $lastLogin->lt(now()->subDays(30)) && $orders === 0) {
            return 'Ít hoạt động';
        }

        if ($logins >= 5 && $spent < 10000000 && $orders <= 2) {
            return 'Tiềm năng';
        }

        return 'Bình thường';
    }

    private function recentlyViewedProducts(int $userId, int $limit): Collection
    {
        $recentIds = UserProductView::query()
            ->where('user_id', $userId)
            ->orderByDesc('viewed_at')
            ->limit($limit)
            ->pluck('product_id');

        if ($recentIds->isEmpty()) {
            return collect();
        }

        $order = $recentIds->values()->all();
        return Product::query()
            ->whereIn('id', $recentIds)
            ->active()
            ->with(['category', 'brand'])
            ->get()
            ->sortBy(fn (Product $p) => array_search($p->id, $order, true))
            ->values();
    }

    private function tierFromTotalSpent(float $totalSpent): string
    {
        if ($totalSpent >= 30000000) {
            return 'Gold';
        }
        if ($totalSpent >= 10000000) {
            return 'Silver';
        }
        return 'Bronze';
    }

    private function tierBenefits(string $tier): array
    {
        return match ($tier) {
            'Gold' => [
                'badge' => 'Gold',
                'discount_hint' => 'Ưu đãi VIP (gợi ý): mã giảm giá riêng, hỗ trợ ưu tiên.',
                'free_shipping_hint' => 'Gợi ý: Freeship cho đơn giá trị cao.',
            ],
            'Silver' => [
                'badge' => 'Silver',
                'discount_hint' => 'Gợi ý: ưu đãi sinh nhật, voucher định kỳ.',
                'free_shipping_hint' => 'Gợi ý: freeship theo ngưỡng.',
            ],
            default => [
                'badge' => 'Bronze',
                'discount_hint' => 'Gợi ý: voucher chào mừng / voucher lần mua tiếp theo.',
                'free_shipping_hint' => 'Gợi ý: freeship khi đạt ngưỡng.',
            ],
        };
    }

    private function personalizedMessages(float $spent, ?string $topCategory, ?string $topBrand, string $tier): array
    {
        $messages = [];

        $messages[] = 'Bạn đã chi tiêu tổng cộng ' . number_format($spent, 0, ',', '.') . ' VNĐ.';

        if ($topCategory) {
            $messages[] = 'Bạn thường mua sản phẩm thuộc danh mục ' . $topCategory . '.';
        }
        if ($topBrand) {
            $messages[] = 'Thương hiệu bạn quan tâm nhiều: ' . $topBrand . '.';
        }

        $messages[] = 'Hạng thành viên hiện tại: ' . $tier . '.';

        return $messages;
    }
}

