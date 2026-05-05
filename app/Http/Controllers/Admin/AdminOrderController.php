<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product'])
            ->latest();

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('payment_method') && $request->payment_method !== '') {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by order number or customer name
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,completed,cancelled'
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        // Prevent status updates if order is already completed (user confirmed receipt)
        if ($oldStatus === 'completed') {
            return back()->with('error', 'Không thể cập nhật trạng thái đơn hàng đã hoàn tất! Khách hàng đã xác nhận nhận hàng.');
        }

        // Update order status
        $order->update(['status' => $newStatus]);

        // Send notification when order is marked as delivered
        if ($oldStatus !== 'delivered' && $newStatus === 'delivered') {
            // Set delivered_at timestamp
            $order->update(['delivered_at' => now()]);
            
            // Send delivery notification
            \App\Models\Notification::create([
                'user_id' => $order->user_id,
                'type' => 'delivery_notification',
                'title' => '📦 Đơn hàng của bạn đã giao',
                'message' => 'Đơn hàng #' . $order->order_number . ' đã được giao. Vui lòng xác nhận nhận hàng để hoàn tất đơn hàng.',
                'link' => route('orders.show', $order),
                'icon' => '📦',
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Trạng thái đơn hàng đã được cập nhật!');
    }

    public function confirmPaymentReceived(Order $order)
    {
        // Only allow for COD orders
        if ($order->payment_method !== 'cod') {
            return back()->with('error', 'Không thể xác nhận thanh toán cho đơn hàng này!');
        }

        // Check if already confirmed by admin
        if (str_contains($order->notes ?? '', 'Admin đã xác nhận nhận tiền COD')) {
            return back()->with('error', 'Đơn hàng này đã được xác nhận nhận tiền!');
        }

        // Update payment status to paid and add confirmation note
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => $order->paid_at ?? now(), // Keep existing paid_at if set, otherwise set now
            'notes' => ($order->notes ?? '') . "\n✅ Admin đã xác nhận nhận tiền COD - " . now()->format('d/m/Y H:i'),
        ]);

        // Create notification for user
        \App\Models\Notification::create([
            'user_id' => $order->user_id,
            'type' => 'payment_received',
            'title' => '✅ Thanh toán COD đã được xác nhận',
            'message' => 'Admin đã xác nhận nhận tiền cho đơn hàng #' . $order->order_number . ' (' . number_format($order->total, 0, ',', '.') . '₫). Cảm ơn bạn đã thanh toán!',
            'link' => route('orders.show', $order),
            'icon' => '✅',
            'is_read' => false,
        ]);

        return back()->with('success', 'Đã xác nhận nhận tiền COD! Doanh thu đã được cập nhật.');
    }
}
