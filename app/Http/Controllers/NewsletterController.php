<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Show newsletter subscription form
     */
    public function showSubscriptionForm()
    {
        return view('newsletter.subscribe');
    }

    /**
     * Subscribe to newsletter
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'preferences' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng kiểm tra lại thông tin!',
                'errors' => $validator->errors()
            ], 422);
        }

        $subscription = $this->emailService->subscribeToNewsletter(
            $request->email,
            $request->name,
            $request->preferences
        );

        if ($subscription) {
            return response()->json([
                'success' => true,
                'message' => 'Đăng ký thành công! Vui lòng kiểm tra email để nhận mã giảm giá.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra, vui lòng thử lại sau!'
        ], 500);
    }

    /**
     * Unsubscribe from newsletter
     */
    public function unsubscribe($token)
    {
        $success = $this->emailService->unsubscribeFromNewsletter($token);

        if ($success) {
            return view('newsletter.unsubscribed', ['success' => true]);
        }

        return view('newsletter.unsubscribed', ['success' => false]);
    }

    /**
     * Get newsletter statistics (API)
     */
    public function getStats()
    {
        $stats = $this->emailService->getNewsletterStats();
        return response()->json($stats);
    }

    /**
     * Admin: Show newsletter dashboard
     */
    public function adminIndex()
    {
        $stats = $this->emailService->getNewsletterStats();
        $recentSubscribers = NewsletterSubscription::active()
            ->orderBy('subscribed_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.newsletter.index', compact('stats', 'recentSubscribers'));
    }

    /**
     * Admin: Send newsletter
     */
    public function adminSendNewsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'test_email' => 'nullable|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng kiểm tra lại thông tin!',
                'errors' => $validator->errors()
            ], 422);
        }

        $result = $this->emailService->sendNewsletter(
            $request->subject,
            $request->content,
            $request->test_email
        );

        return response()->json([
            'success' => true,
            'message' => $request->test_email 
                ? 'Email test đã được gửi!' 
                : "Đã gửi newsletter thành công! Sent: {$result['sent']}, Failed: {$result['failed']}",
            'data' => $result
        ]);
    }

    /**
     * Admin: Export subscribers to CSV
     */
    public function exportSubscribers()
    {
        $subscribers = NewsletterSubscription::active()
            ->orderBy('subscribed_at', 'desc')
            ->get();

        $filename = 'newsletter_subscribers_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($subscribers) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header row
            fputcsv($file, ['Email', 'Name', 'Subscribed At']);
            
            // Data rows
            foreach ($subscribers as $subscriber) {
                fputcsv($file, [
                    $subscriber->email,
                    $subscriber->name,
                    $subscriber->subscribed_at->format('Y-m-d H:i:s'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
