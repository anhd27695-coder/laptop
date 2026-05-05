<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use App\Services\InventoryReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display user's orders
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Check if cart items qualify for combo discount (laptop + accessories)
     * Returns discount amount if applicable
     */
    private function calculateComboDiscount($cartItems)
    {
        $hasLaptop = false;
        $hasAccessory = false;

        foreach ($cartItems as $item) {
            $categoryName = $item->product->category->name;

            // Check for laptop categories
            if (str_contains($categoryName, 'Laptop')) {
                $hasLaptop = true;
            }

            // Check for accessory categories
            if (in_array($categoryName, ['Phụ Kiện', 'RAM', 'SSD'])) {
                $hasAccessory = true;
            }
        }

        if ($hasLaptop && $hasAccessory) {
            // Calculate 5% discount on original price (not flash sale)
            $subtotal = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
            return $subtotal * 0.05; // 5% discount
        }

        return 0;
    }

    /**
     * Prepare checkout with selected items
     */
    public function prepareCheckout(Request $request)
    {
        $selectedItems = json_decode($request->input('selected_items'), true);
        
        if (empty($selectedItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán!');
        }
        
        // Store selected items in session
        session(['selected_cart_items' => $selectedItems]);
        
        return redirect()->route('checkout');
    }

    /**
     * Show checkout page
     */
    public function checkout()
    {
        // Get selected items from session or all items if not set
        $selectedItemIds = session('selected_cart_items');
        
        $query = CartItem::with('product')->where('user_id', Auth::id());
        
        // If there are selected items, filter by them
        if ($selectedItemIds && is_array($selectedItemIds)) {
            $query->whereIn('id', $selectedItemIds);
        }
        
        $cartItems = $query->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng trống!');
        }

        $subtotal = $cartItems->sum(function ($item) {
            $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price;
            return $item->quantity * $unit;
        });

        $shipping = $subtotal > 10000000 ? 0 : 50000;
        
        // Calculate combo discount
        $comboDiscount = $this->calculateComboDiscount($cartItems);
        
        // Get voucher from session if applied
        $voucher = null;
        $discount = 0;
        if (session()->has('applied_voucher')) {
            $voucherCode = session('applied_voucher');
            $voucher = \App\Models\Voucher::where('code', $voucherCode)->first();
            if ($voucher && $voucher->isValid()) {
                $discount = $voucher->calculateDiscount($subtotal);
            } else {
                session()->forget('applied_voucher');
            }
        }
        
        $total = $subtotal + $shipping - $discount - $comboDiscount;

        return view('orders.checkout', compact('cartItems', 'subtotal', 'shipping', 'discount', 'comboDiscount', 'voucher', 'total'));
    }

    /**
     * Apply voucher
     */
    public function applyVoucher(Request $request)
    {
        // Manual validation for AJAX compatibility
        if (!$request->voucher_code || trim($request->voucher_code) === '') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Vui lòng nhập mã voucher!']);
            }
            return back()->with('error', 'Vui lòng nhập mã voucher!');
        }

        $voucher = \App\Models\Voucher::where('code', strtoupper($request->voucher_code))->first();

        if (!$voucher) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Mã voucher không tồn tại!']);
            }
            return back()->with('error', 'Mã voucher không tồn tại!');
        }

        if (!$voucher->isValid()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Mã voucher không còn hiệu lực!']);
            }
            return back()->with('error', 'Mã voucher không còn hiệu lực!');
        }

        // Check if voucher is assigned to a specific user (from lucky wheel)
        if ($voucher->user_id !== null && $voucher->user_id !== Auth::id()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Mã voucher này không thuộc về bạn!']);
            }
            return back()->with('error', 'Mã voucher này không thuộc về bạn!');
        }

        $cartItems = CartItem::with('product')->where('user_id', Auth::id())->get();
        $subtotal = $cartItems->sum(function($item) {
            $unit = $item->flash_price !== null ? $item->flash_price : $item->product->price;
            return $item->quantity * $unit;
        });

        if ($subtotal < $voucher->min_order_value) {
            $message = 'Đơn hàng chưa đủ giá trị tối thiểu ' . number_format($voucher->min_order_value, 0, ',', '.') . '₫';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message]);
            }
            return back()->with('error', $message);
        }

        session(['applied_voucher' => $voucher->code]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Đã áp dụng mã giảm giá!']);
        }
        return back()->with('success', 'Đã áp dụng mã giảm giá!');
    }
    
    /**
     * Remove voucher
     */
    public function removeVoucher(Request $request)
    {
        session()->forget('applied_voucher');
        
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa mã giảm giá!']);
        }
        return back()->with('success', 'Đã xóa mã giảm giá!');
    }

    /**
     * Refresh reservation TTL while user remains on checkout
     */
    public function refreshReservation(Request $request)
    {
        $selectedItemIds = session('selected_cart_items');

        $query = CartItem::with('product')->where('user_id', Auth::id());
        if ($selectedItemIds && is_array($selectedItemIds)) {
            $query->whereIn('id', $selectedItemIds);
        }

        $cartItems = $query->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Không có sản phẩm trong giỏ hàng để giữ hàng.']);
        }

        try {
            $reservations = app(InventoryReservationService::class)->reserveForCheckout(Auth::id(), $cartItems, 10);
            $expiresAt = $reservations->first()?->expires_at;

            return response()->json([
                'success' => true,
                'expires_at' => $expiresAt ? $expiresAt->toISOString() : null,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Place order
     */
    public function placeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'payment_method' => 'required|in:cod,vnpay,momo',
            'notes' => 'nullable|string|max:500',
            'shipping_fee' => 'nullable|numeric|min:0',
        ]);

        // Get selected items from session
        $selectedItemIds = session('selected_cart_items');
        
        $query = CartItem::with('product')->where('user_id', Auth::id());
        
        // If there are selected items, filter by them
        if ($selectedItemIds && is_array($selectedItemIds)) {
            $query->whereIn('id', $selectedItemIds);
        }
        
        $cartItems = $query->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng trống!');
        }

        DB::beginTransaction();
        try {
            // Calculate totals
            $subtotal = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);
            
            // Use shipping fee from request or fallback
            // Note: In production, this should be re-calculated via Service to prevent tampering
            $shipping = $request->input('shipping_fee') !== null 
                        ? (float) $request->input('shipping_fee') 
                        : ($subtotal > 10000000 ? 0 : 50000);
            
            // Calculate combo discount
            $comboDiscount = $this->calculateComboDiscount($cartItems);
            
            // Apply voucher if exists
            $discount = 0;
            $voucherCode = null;
            if (session()->has('applied_voucher')) {
                $voucher = \App\Models\Voucher::where('code', session('applied_voucher'))->first();
                if ($voucher && $voucher->isValid()) {
                    $discount = $voucher->calculateDiscount($subtotal);
                    $voucherCode = $voucher->code;
                    $voucher->increment('used_count');
                }
                session()->forget('applied_voucher');
            }
            
            $total = $subtotal + $shipping - $discount - $comboDiscount;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'tax' => 0,
                'discount' => $discount,
                'combo_discount' => $comboDiscount,
                'voucher_code' => $voucherCode,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                // determine price to save
                $unitPrice = $cartItem->flash_price !== null ? $cartItem->flash_price : $cartItem->product->price;

                $orderData = [
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'quantity' => $cartItem->quantity,
                    'price' => $unitPrice,
                    'subtotal' => $cartItem->quantity * $unitPrice,
                ];

                // if item came from flash sale, persist additional columns
                if ($cartItem->flash_sale_id) {
                    $orderData['flash_sale_id'] = $cartItem->flash_sale_id;
                    $orderData['flash_price'] = $cartItem->flash_price;
                }

                OrderItem::create($orderData);

                // Reduce stock in main product table
                $cartItem->product->decrement('stock', $cartItem->quantity);

                // update flash sale product sold quantity if applicable
                if ($cartItem->flash_sale_id) {
                    $fsp = \App\Models\FlashSaleProduct::where('flash_sale_id', $cartItem->flash_sale_id)
                        ->where('product_id', $cartItem->product_id)
                        ->first();
                    if ($fsp) {
                        $fsp->increment('sold_quantity', $cartItem->quantity);
                    }
                }
            }

            // Clear ONLY selected cart items for COD
            if ($validated['payment_method'] === 'cod') {
                if ($selectedItemIds && is_array($selectedItemIds)) {
                    CartItem::whereIn('id', $selectedItemIds)->where('user_id', Auth::id())->delete();
                } else {
                    CartItem::where('user_id', Auth::id())->delete();
                }
                // Clear selected items from session
                session()->forget('selected_cart_items');
            }
            
            // 🎰 REWARD: Give lucky spin for orders >= 50 million VND
            if ($total >= 50000000) {
                // Add lucky spin to user's session
                $currentSpins = session('lucky_spins', 0);
                session(['lucky_spins' => $currentSpins + 1]);
                
                // Create notification
                \App\Models\Notification::create([
                    'user_id' => Auth::id(),
                    'type' => 'lucky_spin',
                    'title' => '🎉 Bạn nhận được 1 lượt quay!',
                    'message' => 'Chúc mừng! Đơn hàng ' . number_format($total, 0, ',', '.') . '₫ của bạn đã nhận được 1 lượt quay Vòng quay may mắn! Nhanh tay vào quay để nhận phần thưởng hấp dẫn.',
                    'link' => route('lucky-wheel'),
                    'icon' => '🎰',
                    'is_read' => false,
                ]);
            }
            
            // ⭐ LOYALTY POINTS: Award points based on order value
            $user = Auth::user();
            if ($total < 10000000) {
                // Under 10M: 10 points
                $user->addPoints(10, 'Tích điểm từ đơn hàng ' . number_format($total, 0, ',', '.') . '₫');
            } elseif ($total >= 10000000 && $total < 30000000) {
                // 10M - 30M: 15 points
                $user->addPoints(15, 'Tích điểm từ đơn hàng ' . number_format($total, 0, ',', '.') . '₫');
            } else {
                // Over 30M: 25 points
                $user->addPoints(25, 'Tích điểm từ đơn hàng ' . number_format($total, 0, ',', '.') . '₫');
            }

            // Handle different payment methods
            // For COD: commit immediately and show success
            if ($validated['payment_method'] === 'cod') {
                DB::commit();
                return redirect()->route('orders.show', $order)
                    ->with('success', 'Đặt hàng thành công! Mã đơn hàng: ' . $order->order_number);
            }

            // If payment method is MoMo and type is selected, redirect to payment
            if ($order->payment_method === 'momo' && $request->has('momo_type')) {
                $paymentType = $request->input('momo_type', 'qr');
                $orderInfo = "Thanh toán đơn hàng #" . $order->order_number;
                $amount = (string) intval($order->total); // MoMo requires integer amount
                $returnUrl = route('momo.callback');
                $notifyUrl = route('momo.notify');

                $momoService = app(\App\Services\MoMoService::class);
                $response = $momoService->createPayment(
                    $order->order_number,
                    $amount,
                    $orderInfo,
                    $returnUrl,
                    $notifyUrl,
                    $paymentType
                );

                \Log::info('MoMo Response', $response);

                if (isset($response['payUrl'])) {
                    $order->update(['notes' => ($order->notes ?? '') . "\nMoMo RequestID: " . $response['requestId'] . " | Type: " . $paymentType]);
                    // Commit transaction so order exists when callback arrives
                    DB::commit();
                    // Store order ID to track if payment fails
                    session(['pending_payment_order_id' => $order->id]);
                    return redirect($response['payUrl']);
                } else {
                    // MoMo payment creation failed - rollback everything
                    DB::rollBack();
                    \Log::error('MoMo Payment Error - No payUrl', $response);
                    return redirect()->route('checkout')
                        ->with('error', 'Không thể kết nối đến MoMo. Vui lòng thử lại. Lỗi: ' . ($response['message'] ?? 'Unknown'));
                }
            }

            // If MoMo but no type selected, commit and show order page with modal
            if ($order->payment_method === 'momo') {
                DB::commit();
                session(['pending_payment_order_id' => $order->id]);
                return redirect()->route('orders.show', $order)
                    ->with('success', 'Đơn hàng đã được tạo! Vui lòng chọn phương thức thanh toán MoMo.')
                    ->with('auto_open_momo', true);
            }

            // VNPAY Payment Handling
            if ($order->payment_method === 'vnpay') {
                $vnp_TmnCode = config('vnpay.tmn_code');
                $vnp_HashSecret = config('vnpay.hash_secret');
                $vnp_Url = config('vnpay.url');
                $vnp_Returnurl = config('vnpay.return_url');
                
                $vnp_TxnRef = $order->order_number;
                $vnp_OrderInfo = "Thanh toan don hang #" . $order->order_number;
                $vnp_OrderType = 'billpayment';
                $vnp_Amount = $order->total * 100; // Convert to VND (multiply by 100)
                $vnp_Locale = 'vn';
                $vnp_IpAddr = $request->ip();

                $inputData = array(
                    "vnp_Version" => "2.1.0",
                    "vnp_TmnCode" => $vnp_TmnCode,
                    "vnp_Amount" => $vnp_Amount,
                    "vnp_Command" => "pay",
                    "vnp_CreateDate" => date('YmdHis'),
                    "vnp_CurrCode" => "VND",
                    "vnp_IpAddr" => $vnp_IpAddr,
                    "vnp_Locale" => $vnp_Locale,
                    "vnp_OrderInfo" => $vnp_OrderInfo,
                    "vnp_OrderType" => $vnp_OrderType,
                    "vnp_ReturnUrl" => $vnp_Returnurl,
                    "vnp_TxnRef" => $vnp_TxnRef,
                );

                ksort($inputData);
                $query = "";
                $i = 0;
                $hashdata = ""; // Ensure hashdata is constructed exactly as VNPAY requires
                foreach ($inputData as $key => $value) {
                    if ($i == 1) {
                        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                    } else {
                        $hashdata .= urlencode($key) . "=" . urlencode($value);
                        $i = 1;
                    }
                    $query .= urlencode($key) . "=" . urlencode($value) . '&';
                }

                $vnp_Url = $vnp_Url . "?" . $query;
                if (isset($vnp_HashSecret)) {
                    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
                }

                // Commit transaction so order exists when callback arrives
                DB::commit();
                // Store order ID to track if payment fails
                session(['pending_payment_order_id' => $order->id]);
                return redirect($vnp_Url);
            }

            // Fallback (should not reach here)
            DB::commit();
            return redirect()->route('orders.show', $order)
                ->with('success', 'Đặt hàng thành công! Mã đơn hàng: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        // Check ownership
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel order
     */
    public function cancel(Order $order)
    {
        // Check ownership
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($order->status, ['pending', 'processing'])) {
            return back()->with('error', 'Không thể hủy đơn hàng này!');
        }

        $order->update(['status' => 'cancelled']);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock', $item->quantity);
            }
        }

        // Restore cart items only if they don't already exist
        foreach ($order->items as $item) {
            if ($item->product) {
                // Check if item already exists in cart
                $existingCartItem = \App\Models\CartItem::where('user_id', $order->user_id)
                    ->where('product_id', $item->product_id)
                    ->first();
                
                if (!$existingCartItem) {
                    // Only create if doesn't exist
                    \App\Models\CartItem::create([
                        'user_id' => $order->user_id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity
                    ]);
                }
                // If already exists, don't add to avoid duplication
            }
        }

        return back()->with('success', 'Đã hủy đơn hàng và khôi phục giỏ hàng!');
    }

    /**
     * Confirm receipt and complete order
     */
    public function confirmReceipt(Order $order)
    {
        // Check ownership
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow confirmation if order is delivered
        if ($order->status !== 'delivered') {
            return back()->with('error', 'Chỉ có thể xác nhận nhận hàng khi đơn hàng đã giao!');
        }

        // Update order status to completed
        $order->update(['status' => 'completed']);

        // Create notification for customer
        \App\Models\Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order_completed',
            'title' => '✅ Đơn hàng hoàn tất',
            'message' => 'Bạn đã xác nhận nhận hàng cho đơn hàng #' . $order->order_number . '. Cảm ơn bạn đã mua sắm!',
            'link' => route('orders.show', $order),
            'icon' => '✅',
            'is_read' => false,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã xác nhận nhận hàng! Đơn hàng đã hoàn tất.');
    }

    /**
     * Confirm payment for COD orders
     */
    public function confirmPayment(Order $order)
    {
        // Check ownership
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow confirmation for COD orders that are delivered and payment is still pending
        if ($order->payment_method !== 'cod' || $order->status !== 'delivered' || $order->payment_status !== 'pending') {
            return back()->with('error', 'Không thể xác nhận thanh toán cho đơn hàng này!');
        }

        // Update payment status to paid
        $order->update([
            'payment_status' => 'paid',
            'paid_at' => now()
        ]);

        // Create notification for admin (optional - admin can confirm directly)
        \App\Models\Notification::create([
            'user_id' => 1, // Admin user ID (assuming admin has ID 1)
            'type' => 'payment_confirmed',
            'title' => '💰 Khách hàng đã xác nhận thanh toán COD',
            'message' => 'Khách hàng đã xác nhận thanh toán cho đơn hàng #' . $order->order_number . ' (' . number_format($order->total, 0, ',', '.') . '₫).',
            'link' => route('admin.orders.show', $order),
            'icon' => '💰',
            'is_read' => false,
        ]);

        return back()->with('success', 'Cảm ơn bạn đã xác nhận thanh toán! Admin sẽ xác nhận đã nhận tiền.');
    }
    public function vnpayReturn(Request $request)
    {
        // Require config for validation
        $vnp_HashSecret = config('vnpay.hash_secret');
        
        $inputData = array();
        foreach ($request->all() as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $inputData[$key] = $value;
            }
        }
        
        $vnp_SecureHash = $inputData['vnp_SecureHash'];
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);
        
        // Validate signature
        if ($secureHash === $vnp_SecureHash) {
            $orderNumber = $inputData['vnp_TxnRef'];
            $order = Order::where('order_number', $orderNumber)->first();
            
            if (!$order) {
                return redirect()->route('home')->with('error', 'Đơn hàng không tồn tại: ' . $orderNumber);
            }

            // Re-authenticate user if session was lost
            if (!auth()->check() && $order->user_id) {
                \Auth::loginUsingId($order->user_id);
            }

            if ($inputData['vnp_ResponseCode'] == '00') {
                // Payment successful - update order status
                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'processing',
                        'notes' => ($order->notes ?? '') . "\nVNPAY Success: " . json_encode($inputData)
                    ]);
                    
                    // Clear ONLY selected cart items on successful VNPAY payment
                    $selectedItemIds = session('selected_cart_items');
                    if ($selectedItemIds && is_array($selectedItemIds)) {
                        CartItem::whereIn('id', $selectedItemIds)->where('user_id', $order->user_id)->delete();
                    } else {
                        CartItem::where('user_id', $order->user_id)->delete();
                    }
                    
                    // Clear selected items from session
                    session()->forget('selected_cart_items');
                }
                
                // Clear pending payment session
                session()->forget('pending_payment_order_id');
                
                return redirect()->route('orders.show', $order)
                    ->with('success', 'Thanh toán VNPAY thành công!');
            } else {
                // Payment failed - delete the order and restore stock
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }
                
                $order->delete();
                
                // Clear pending payment session
                session()->forget('pending_payment_order_id');
                
                return redirect()->route('checkout')
                    ->with('error', 'Thanh toán VNPAY thất bại. Mã lỗi: ' . $inputData['vnp_ResponseCode']);
            }
        } else {
            return redirect()->route('home')->with('error', 'Chữ ký không hợp lệ!');
        }
    }
}
