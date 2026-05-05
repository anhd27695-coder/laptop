<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Services\MoMoService;
use App\Services\InventoryReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class MoMoController extends Controller
{
    protected $momoService;

    public function __construct(MoMoService $momoService)
    {
        $this->momoService = $momoService;
    }

    /**
     * Create MoMo payment
     */
    public function createPayment(Request $request, Order $order)
    {
        // Check if order belongs to current user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if order is pending
        if ($order->status !== 'pending') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Đơn hàng này không thể thanh toán!');
        }

        $paymentType = $request->input('payment_type', 'qr'); // qr, atm, credit
        $orderInfo = "Thanh toán đơn hàng #" . $order->order_number;
        $amount = (string) $order->total; // MoMo requires string
        $returnUrl = route('momo.callback');
        $notifyUrl = route('momo.notify');

        $response = $this->momoService->createPayment(
            $order->order_number,
            $amount,
            $orderInfo,
            $returnUrl,
            $notifyUrl,
            $paymentType
        );

        Log::info('MoMo Response', $response);

        if (isset($response['payUrl'])) {
            // Save requestId to order for verification
            $order->update(['notes' => ($order->notes ?? '') . "\nMoMo RequestID: " . $response['requestId'] . " | Type: " . $paymentType]);
            
            return redirect($response['payUrl']);
        }

        Log::error('MoMo Payment Creation Failed', $response);
        
        return redirect()->route('orders.show', $order)
            ->with('error', 'Không thể tạo thanh toán MoMo. Vui lòng thử lại!');
    }

    /**
     * Handle MoMo callback (user returns from MoMo)
     */
    public function callback(Request $request)
    {
        $data = $request->all();
        
        Log::info('MoMo Callback Received', $data);
        
        // Verify signature
        if (!$this->momoService->verifySignature($data)) {
            return redirect()->route('home')
                ->with('error', 'Chữ ký không hợp lệ!');
        }

        $order = Order::where('order_number', $data['orderId'])->first();

        if (!$order) {
            return redirect()->route('home')
                ->with('error', 'Không tìm thấy đơn hàng!');
        }

        // Re-authenticate user if session was lost
        if (!auth()->check() && $order->user_id) {
            Auth::loginUsingId($order->user_id);
        }

        // resultCode = 0 means success
        if ($data['resultCode'] == 0) {
            if ($order->payment_status !== 'paid') {
                // Confirm reservation now (consume stock)
                app(InventoryReservationService::class)->confirmOrderReservations($order);
            }

            // Payment successful - update order status
            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'processing'
            ]);

            // Clear ONLY selected cart items if user checked out partial cart
            $selectedItemIds = session('selected_cart_items');
            if ($selectedItemIds && is_array($selectedItemIds)) {
                CartItem::whereIn('id', $selectedItemIds)->where('user_id', $order->user_id)->delete();
            } else {
                CartItem::where('user_id', $order->user_id)->delete();
            }
            session()->forget('selected_cart_items');
            
            // Clear pending payment session
            session()->forget('pending_payment_order_id');

            return redirect()->route('orders.show', $order)
                ->with('success', 'Thanh toán thành công! Đơn hàng của bạn đang được xử lý.');
        }

        // Payment failed - mark order as cancelled instead of deleting
        $errorMessage = $data['message'] ?? 'Unknown error';
        // compute transId separately to avoid interpolation parsing issues
        $transId = $data['transId'] ?? 'N/A';
        $order->update([
            'status' => 'cancelled',
            'payment_status' => 'failed',
            'notes' => ($order->notes ?? '') . "\nPayment failed: {$errorMessage} (ResultCode: {$data['resultCode']}, TransId: {$transId})"
        ]);
        
        // Release reservation holds (stock was not consumed yet)
        try {
            app(InventoryReservationService::class)->releaseOrderReservations($order, 'released');
        } catch (\Throwable $ignored) {
            // ignore
        }
        
        // Clear pending payment session
        session()->forget('pending_payment_order_id');

        return redirect()->route('checkout')
            ->with('error', 'Thanh toán thất bại: ' . $errorMessage);
    }

    /**
     * Handle MoMo IPN (Instant Payment Notification)
     */
    public function notify(Request $request)
    {
        $data = $request->all();
        
        Log::info('MoMo IPN Received', $data);

        // Verify signature
        if (!$this->momoService->verifySignature($data)) {
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $order = Order::where('order_number', $data['orderId'])->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Update order status
        if ($data['resultCode'] == 0) {
            if ($order->payment_status !== 'paid') {
                try {
                    app(InventoryReservationService::class)->confirmOrderReservations($order);
                } catch (\Throwable $e) {
                    Log::error('Confirm reservation failed', ['order' => $order->id, 'error' => $e->getMessage()]);
                }
            }

            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'processing'
            ]);

            // Clear cart
            if ($order->user_id) {
                $selectedItemIds = session('selected_cart_items');
                if ($selectedItemIds && is_array($selectedItemIds)) {
                    CartItem::whereIn('id', $selectedItemIds)->where('user_id', $order->user_id)->delete();
                } else {
                    CartItem::where('user_id', $order->user_id)->delete();
                }
                session()->forget('selected_cart_items');
            }
        }

        return response()->json(['message' => 'OK'], 200);
    }
}
