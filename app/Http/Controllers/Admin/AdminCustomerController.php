<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Voucher;
use App\Services\UserProfileStatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminCustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'user')
            ->select('users.*')
            ->selectSub(
                Order::query()
                    ->selectRaw('COALESCE(SUM(total),0)')
                    ->whereColumn('user_id', 'users.id')
                    ->whereIn('status', ['delivered', 'completed']),
                'total_spent_success'
            );

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by city
        if ($request->has('city') && $request->city) {
            $query->where('city', $request->city);
        }

        // Filter by smart segment
        $segment = $request->get('segment');
        if ($segment === 'vip') {
            $query->havingRaw('total_spent_success >= 30000000');
        } elseif ($segment === 'potential') {
            $query->havingRaw('total_spent_success < 10000000')
                ->where('login_count', '>=', 5)
                ->withCount('orders')
                ->havingRaw('orders_count <= 2');
        } elseif ($segment === 'inactive') {
            $query->where(function ($q) {
                $q->whereNull('last_login_at')
                    ->orWhere('last_login_at', '<', now()->subDays(30));
            });
        } elseif ($segment === 'normal') {
            $query->havingRaw('total_spent_success < 30000000');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Validate sort_by to prevent SQL injection
        $allowedSorts = ['created_at', 'name', 'email', 'points', 'orders_count'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }
        
        $query->orderBy($sortBy, $sortOrder);

        $customers = $query->withCount('orders')
            ->with(['orders' => function($q) {
                $q->latest()->take(1);
            }])
            ->paginate(20);

        // Add ranking based on points
        $allCustomers = User::where('role', 'user')
            ->orderBy('points', 'desc')
            ->orderBy('created_at', 'asc')
            ->pluck('id')
            ->toArray();
        
        $rankingMap = array_flip($allCustomers);
        
        // Add ranking to each customer
        foreach ($customers as $customer) {
            $customer->ranking = ($rankingMap[$customer->id] ?? 0) + 1;
            $spent = (float) ($customer->total_spent_success ?? 0);
            $customer->tier = $spent >= 30000000 ? 'Gold' : ($spent >= 10000000 ? 'Silver' : 'Bronze');
            $customer->segment = $spent >= 30000000
                ? 'VIP'
                : (
                    ((int) ($customer->login_count ?? 0) >= 5 && $spent < 10000000 && (int) ($customer->orders_count ?? 0) <= 2)
                        ? 'Tiềm năng'
                        : (
                            (empty($customer->last_login_at) || $customer->last_login_at->lt(now()->subDays(30)))
                                ? 'Ít hoạt động'
                                : 'Bình thường'
                        )
                );
        }

        // Get cities for filter
        $cities = User::where('role', 'user')
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->sort();

        return view('admin.customers.index', compact('customers', 'cities'));
    }

    /**
     * Display the specified customer.
     */
    public function show($id)
    {
        /** @var \App\Models\User $customer */
        $customer = User::where('role', 'user')
            ->with(['orders' => function($q) {
                $q->latest()->with('items.product');
            }])
            ->withCount('orders')
            ->findOrFail($id);

        $profileStats = app(UserProfileStatsService::class)->statsForUser($customer, 6);

        // Calculate statistics (admin cards)
        $stats = [
            'total_orders' => $customer->orders->count(),
            'total_spent' => $profileStats['total_spent'] ?? 0,
            'pending_orders' => $customer->orders->where('status', 'pending')->count(),
            'completed_orders' => $customer->orders->whereIn('status', ['delivered', 'completed'])->count(),
            'cancelled_orders' => $customer->orders->where('status', 'cancelled')->count(),
            'average_order_value' => $customer->orders->whereIn('status', ['delivered', 'completed'])->avg('total') ?? 0,
            'tier' => $profileStats['tier'] ?? 'Bronze',
            'segment' => app(UserProfileStatsService::class)->segmentFromStats($profileStats),
            'login_count' => $profileStats['login_count'] ?? 0,
            'last_login_at' => $profileStats['last_login_at'] ?? null,
            'top_category' => $profileStats['top_category'] ?? null,
            'top_brand' => $profileStats['top_brand'] ?? null,
            'total_products_bought' => $profileStats['total_products_bought'] ?? 0,
            'recently_viewed_products' => $profileStats['recently_viewed_products'] ?? collect(),
            'personalized_messages' => $profileStats['personalized_messages'] ?? [],
        ];

        // Calculate ranking
        $ranking = User::where('role', 'user')
            ->where('points', '>', $customer->points)
            ->count() + 1;
        
        $stats['ranking'] = $ranking;
        $stats['points'] = $customer->points;

        $trend = app(UserProfileStatsService::class)->revenueTrendForUser($customer, 6);

        return view('admin.customers.show', compact('customer', 'stats', 'trend'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit($id)
    {
        $customer = User::where('role', 'user')->findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer.
     */
    public function update(Request $request, $id)
    {
        $customer = User::where('role', 'user')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'points' => 'nullable|integer|min:0',
        ]);

        // Update password if provided
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.show', $customer->id)
            ->with('success', 'Cập nhật thông tin khách hàng thành công!');
    }

    /**
     * Remove the specified customer.
     */
    public function destroy($id)
    {
        $customer = User::where('role', 'user')->findOrFail($id);
        
        // Check if customer has orders
        if ($customer->orders()->count() > 0) {
            return redirect()
                ->route('admin.customers.index')
                ->with('error', 'Không thể xóa khách hàng đã có đơn hàng!');
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Xóa khách hàng thành công!');
    }

    /**
     * Update customer points.
     */
    public function updatePoints(Request $request, $id)
    {
        $customer = User::where('role', 'user')->findOrFail($id);

        $validated = $request->validate([
            'points' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $oldPoints = $customer->points;
        $customer->points = $validated['points'];
        $customer->save();

        // Create notification
        $pointsDiff = $validated['points'] - $oldPoints;
        if ($pointsDiff != 0) {
            \App\Models\Notification::create([
                'user_id' => $customer->id,
                'type' => 'points',
                'title' => $pointsDiff > 0 ? '🎁 Bạn nhận được điểm thưởng!' : '⚠️ Điểm thưởng đã được điều chỉnh',
                'message' => $validated['reason'] ?? 'Admin đã cập nhật điểm thưởng của bạn',
                'link' => route('profile'),
                'icon' => '⭐',
                'is_read' => false,
            ]);
        }

        return redirect()
            ->route('admin.customers.show', $customer->id)
            ->with('success', 'Cập nhật điểm thưởng thành công!');
    }

    /**
     * Export customers to CSV.
     */
    public function export()
    {
        $customers = User::where('role', 'user')
            ->withCount('orders')
            ->get();

        $filename = 'customers_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($customers) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'ID',
                'Tên',
                'Email',
                'Số điện thoại',
                'Địa chỉ',
                'Thành phố',
                'Mã bưu điện',
                'Điểm thưởng',
                'Số đơn hàng',
                'Ngày đăng ký',
            ]);

            // Data
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->id,
                    $customer->name,
                    $customer->email,
                    $customer->phone,
                    $customer->address,
                    $customer->city,
                    $customer->postal_code,
                    $customer->points,
                    $customer->orders_count,
                    $customer->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Create a personalized voucher for a customer.
     */
    public function createPersonalizedVoucher(Request $request, $id)
    {
        /** @var \App\Models\User $customer */
        $customer = User::where('role', 'user')->findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:1',
            'min_order_value' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'days_valid' => 'nullable|integer|min:1|max:90',
            'description' => 'nullable|string|max:500',
        ]);

        $code = 'CUS' . $customer->id . strtoupper(Str::random(6));
        $days = (int) ($validated['days_valid'] ?? 14);

        $voucher = Voucher::create([
            'user_id' => $customer->id,
            'code' => $code,
            'name' => 'Voucher cá nhân hóa cho ' . $customer->name,
            'description' => $validated['description'] ?? 'Voucher cá nhân hóa từ quản trị viên.',
            'type' => $validated['type'],
            'value' => $validated['value'],
            'min_order_value' => $validated['min_order_value'] ?? 0,
            'max_discount' => $validated['type'] === 'percentage' ? ($validated['max_discount'] ?? null) : null,
            'usage_limit' => 1,
            'used_count' => 0,
            'start_date' => now(),
            'end_date' => now()->addDays($days),
            'is_active' => true,
        ]);

        \App\Models\Notification::create([
            'user_id' => $customer->id,
            'type' => 'voucher',
            'title' => '🎁 Bạn có voucher mới',
            'message' => 'Bạn nhận được voucher cá nhân hóa: ' . $voucher->code,
            'link' => route('vouchers.my-vouchers'),
            'icon' => '🎟️',
            'is_read' => false,
        ]);

        return redirect()->route('admin.customers.show', $customer->id)
            ->with('success', 'Đã tạo voucher cá nhân hóa: ' . $voucher->code);
    }
}
