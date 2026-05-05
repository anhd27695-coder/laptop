<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MoMoController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminBrandController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\StatisticsController;
use App\Http\Controllers\Admin\VoucherController;
use App\Http\Controllers\Admin\AdminPreferencesController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ContactController;


/*
|--------------------------------------------------------------------------
| Web Routes - Frontend
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');
Route::get('/brand/{slug}', [ProductController::class, 'brand'])->name('products.brand');
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/search/suggestions', [ProductController::class, 'searchSuggestions'])->name('products.search.suggestions');

// Newsletter
Route::get('/newsletter', [NewsletterController::class, 'showSubscriptionForm'])->name('newsletter.form');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('/newsletter/stats', [NewsletterController::class, 'getStats'])->name('newsletter.stats');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

// Blog / Tin tức
Route::get('/tin-tuc', [\App\Http\Controllers\PostController::class, 'index'])->name('posts.index');
Route::get('/tin-tuc/{post}', [\App\Http\Controllers\PostController::class, 'show'])->name('posts.show');

// Test Email Route (Remove in production)
Route::get('/test-email', function() {
    $subscription = new \App\Models\NewsletterSubscription([
        'email' => 'test@example.com',
        'name' => 'Test User',
        'unsubscribe_token' => 'test-token-123'
    ]);
    
    try {
        $emailService = new \App\Services\EmailService();
        $result = $emailService->sendSimpleWelcomeEmail($subscription);
        
        if ($result) {
            return 'Email sent successfully! Check your mail driver (log file or mailtrap).';
        } else {
            return 'Email sending failed. Check logs at storage/logs/laravel.log';
        }
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Test Welcome Email (HTML)
Route::get('/test-welcome-email', function() {
    $email = request()->get('email', 'admin@nexttech.com');
    
    $subscription = new \App\Models\NewsletterSubscription([
        'email' => $email,
        'name' => 'Khách hàng thân mến',
        'unsubscribe_token' => \Illuminate\Support\Str::random(32)
    ]);
    
    try {
        $emailService = new \App\Services\EmailService();
        $result = $emailService->sendSimpleWelcomeEmail($subscription);
        
        if ($result) {
            return "✅ Welcome email sent to: {$email}<br>Check your Gmail inbox!<br><br>Email includes:<br>- Beautiful gradient design<br>- Voucher code: WELCOMETVM<br>- 10% discount (max 100k)";
        } else {
            return 'Email sending failed. Check logs.';
        }
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Test CSRF Token
Route::get('/test-csrf', function() {
    return view('test-csrf');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// Email Verification Routes
use App\Http\Controllers\Auth\EmailVerificationController;
Route::middleware(['auth'])->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware(['throttle:6,1'])->name('verification.send');
});

// Payment Gateway Callbacks (No auth required - user might lose session)
Route::get('/momo/callback', [MoMoController::class, 'callback'])->name('momo.callback');
Route::post('/momo/notify', [MoMoController::class, 'notify'])->name('momo.notify');
Route::get('/vnpay/return', [OrderController::class, 'vnpayReturn'])->name('vnpay.return');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout & Orders
    Route::post('/checkout/prepare', [OrderController::class, 'prepareCheckout'])->name('checkout.prepare');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'placeOrder'])->name('order.place');
    Route::post('/checkout/apply-voucher', [OrderController::class, 'applyVoucher'])->name('checkout.apply-voucher');
    Route::post('/checkout/remove-voucher', [OrderController::class, 'removeVoucher'])->name('checkout.remove-voucher');
    Route::post('/checkout/reservation/refresh', [OrderController::class, 'refreshReservation'])->name('checkout.reservation.refresh');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::put('/orders/{order}/confirm-receipt', [OrderController::class, 'confirmReceipt'])->name('orders.confirm-receipt');
    Route::put('/orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');

    // MoMo Payment
    Route::post('/momo/payment/{order}', [MoMoController::class, 'createPayment'])->name('momo.payment');

    // Reviews
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Wishlist
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/remove/{id}', [\App\Http\Controllers\WishlistController::class, 'remove'])->name('wishlist.remove');

    // User Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [\App\Http\Controllers\NotificationController::class, 'getUnread']);
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    
    // Contact History
    Route::get('/contact-history', [ContactController::class, 'history'])->name('contact.history');
    
    // Lucky Wheel
    Route::get('/lucky-wheel', [\App\Http\Controllers\LuckyWheelController::class, 'index'])->name('lucky-wheel');
    Route::post('/lucky-wheel/spin', [\App\Http\Controllers\LuckyWheelController::class, 'spin'])->name('lucky-wheel.spin');
    Route::post('/lucky-wheel/exchange-points', [\App\Http\Controllers\LuckyWheelController::class, 'exchangePoints'])->name('lucky-wheel.exchange');
    
    // Vouchers
    Route::get('/vouchers/my-vouchers', [\App\Http\Controllers\VoucherController::class, 'myVouchers'])->name('vouchers.my-vouchers');
    
    // Preferences
    Route::post('/preferences/theme', [\App\Http\Controllers\Admin\AdminPreferencesController::class, 'updateTheme'])->name('preferences.theme');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Preferences
    Route::post('/preferences/theme', [AdminPreferencesController::class, 'updateTheme'])->name('preferences.theme');

    // Categories Management
    Route::resource('categories', AdminCategoryController::class);

    // Brands Management
    Route::resource('brands', AdminBrandController::class);

    // Products Management
    Route::resource('products', AdminProductController::class);
    Route::post('products/{product}/toggle-status', [AdminProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('products/{product}/images', [AdminProductController::class, 'uploadImages'])->name('products.images.upload');
    Route::delete('products/images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.delete');
    
    // Product Variants Management
    Route::get('products/{product}/variants', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'index'])->name('products.variants.index');
    Route::get('products/{product}/variants/create', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'create'])->name('products.variants.create');
    Route::post('products/{product}/variants', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'store'])->name('products.variants.store');
    Route::get('products/{product}/variants/{variant}/edit', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'edit'])->name('products.variants.edit');
    Route::put('products/{product}/variants/{variant}', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'update'])->name('products.variants.update');
    Route::delete('products/{product}/variants/{variant}', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'destroy'])->name('products.variants.destroy');
    Route::delete('variant-images/{image}', [\App\Http\Controllers\Admin\AdminProductVariantController::class, 'deleteImage'])->name('variants.images.delete');


    // Orders Management
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('orders/{order}/payment', [AdminOrderController::class, 'updatePayment'])->name('orders.payment');
    Route::patch('orders/{order}/confirm-payment-received', [AdminOrderController::class, 'confirmPaymentReceived'])->name('orders.confirm-payment-received');

    // Reviews Management
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::patch('reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Reports
    Route::get('reports/revenue', [ReportController::class, 'revenue'])->name('reports.revenue');
    
    // Statistics
    Route::get('statistics', [StatisticsController::class, 'index'])->name('statistics');
    
    // Vouchers Management
    Route::resource('vouchers', VoucherController::class);
    
    // Newsletter Management
    Route::get('newsletter', [NewsletterController::class, 'adminIndex'])->name('newsletter.index');
    Route::post('newsletter/send', [NewsletterController::class, 'adminSendNewsletter'])->name('newsletter.send');
    Route::get('newsletter/export', [NewsletterController::class, 'exportSubscribers'])->name('newsletter.export');
    
    // Contacts Management
    Route::get('contacts', [\App\Http\Controllers\Admin\AdminContactController::class, 'index'])->name('contacts.index');
    Route::patch('contacts/{id}/read', [\App\Http\Controllers\Admin\AdminContactController::class, 'markAsRead'])->name('contacts.read');
    Route::patch('contacts/{id}/replied', [\App\Http\Controllers\Admin\AdminContactController::class, 'markAsReplied'])->name('contacts.replied');
    Route::post('contacts/{id}/reply', [\App\Http\Controllers\Admin\AdminContactController::class, 'reply'])->name('contacts.reply');
    Route::delete('contacts/{id}', [\App\Http\Controllers\Admin\AdminContactController::class, 'destroy'])->name('contacts.destroy');
    Route::post('contacts/bulk-read', [\App\Http\Controllers\Admin\AdminContactController::class, 'bulkMarkAsRead'])->name('contacts.bulk-read');
    Route::post('contacts/bulk-delete', [\App\Http\Controllers\Admin\AdminContactController::class, 'bulkDelete'])->name('contacts.bulk-delete');
    
    // Customers Management
    Route::get('customers', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{id}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'show'])->name('customers.show');
    Route::get('customers/{id}/edit', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'edit'])->name('customers.edit');
    Route::put('customers/{id}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'update'])->name('customers.update');
    Route::delete('customers/{id}', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'destroy'])->name('customers.destroy');
    Route::post('customers/{id}/points', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'updatePoints'])->name('customers.update-points');
    Route::get('customers-export', [\App\Http\Controllers\Admin\AdminCustomerController::class, 'export'])->name('customers.export');
    
    // Points Management
    Route::get('points', [\App\Http\Controllers\Admin\AdminPointsController::class, 'index'])->name('points.index');
    Route::post('points/bulk-update', [\App\Http\Controllers\Admin\AdminPointsController::class, 'bulkUpdate'])->name('points.bulk-update');
    Route::post('points/reset-all', [\App\Http\Controllers\Admin\AdminPointsController::class, 'resetAll'])->name('points.reset-all');
    Route::post('points/{id}', [\App\Http\Controllers\Admin\AdminPointsController::class, 'update'])->name('points.update');
    
    // Notifications Management
    Route::get('notifications', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::get('notifications/create', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'create'])->name('notifications.create');
    Route::post('notifications', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'store'])->name('notifications.store');
    Route::delete('notifications/{id}', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Flash Sales Management
    Route::get('flash-sales', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'index'])->name('flash-sales.index');
    Route::get('flash-sales/create', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'create'])->name('flash-sales.create');
    Route::post('flash-sales', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'store'])->name('flash-sales.store');
    Route::get('flash-sales/{flashSale}', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'show'])->name('flash-sales.show');
    Route::get('flash-sales/{flashSale}/edit', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'edit'])->name('flash-sales.edit');
    Route::put('flash-sales/{flashSale}', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'update'])->name('flash-sales.update');
    Route::delete('flash-sales/{flashSale}', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'destroy'])->name('flash-sales.destroy');
    Route::post('flash-sales/{flashSale}/products', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'addProduct'])->name('flash-sales.products.add');
    Route::put('flash-sales/{flashSale}/products/{flashSaleProduct}', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'updateProduct'])->name('flash-sales.products.update');
    Route::delete('flash-sales/{flashSale}/products/{flashSaleProduct}', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'removeProduct'])->name('flash-sales.products.remove');
    Route::post('flash-sales/{flashSale}/products/{flashSaleProduct}/quantity', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'updateSoldQuantity'])->name('flash-sales.products.quantity');
});

// API Flash Sale (Public)
Route::get('/api/flash-sales/active', [\App\Http\Controllers\Admin\AdminFlashSaleController::class, 'getActive']);