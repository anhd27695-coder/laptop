<?php

namespace App\Services;

use App\Models\NewsletterSubscription;
use App\Models\Product;
use App\Mail\NewsletterEmail;
use App\Mail\WelcomeEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailService
{
    /**
     * Subscribe to newsletter
     */
    public function subscribeToNewsletter($email, $name = null, $preferences = null)
    {
        try {
            $subscription = NewsletterSubscription::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'preferences' => $preferences,
                    'status' => 'active',
                    'subscribed_at' => now(),
                    'unsubscribed_at' => null,
                ]
            );

            // Send welcome email for new subscribers
            if ($subscription->wasRecentlyCreated) {
                $this->sendSimpleWelcomeEmail($subscription);
            }

            Log::info('Newsletter subscription successful', ['email' => $email]);
            
            return $subscription;
        } catch (\Exception $e) {
            Log::error('Newsletter subscription failed', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Unsubscribe from newsletter
     */
    public function unsubscribeFromNewsletter($token)
    {
        try {
            $subscription = NewsletterSubscription::where('unsubscribe_token', $token)->first();
            
            if (!$subscription) {
                return false;
            }

            $subscription->unsubscribe();
            
            Log::info('Newsletter unsubscription successful', ['email' => $subscription->email]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Newsletter unsubscription failed', [
                'token' => $token,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send newsletter to all active subscribers
     */
    public function sendNewsletter($subject, $content, $testEmail = null)
    {
        $sent = 0;
        $failed = 0;

        try {
            if ($testEmail) {
                // Send test email
                $testSubscriber = new NewsletterSubscription([
                    'email' => $testEmail,
                    'name' => 'Test User',
                    'unsubscribe_token' => 'test-token'
                ]);
                
                Mail::to($testEmail)->send(new NewsletterEmail($subject, $content, $testSubscriber));
                $sent = 1;
                
                Log::info('Test newsletter sent', ['email' => $testEmail]);
            } else {
                // Send to all active subscribers
                $subscribers = NewsletterSubscription::active()->get();
                
                foreach ($subscribers as $subscriber) {
                    try {
                        Mail::to($subscriber->email)->queue(new NewsletterEmail($subject, $content, $subscriber));
                        $sent++;
                    } catch (\Exception $e) {
                        $failed++;
                        Log::error('Failed to send newsletter', [
                            'email' => $subscriber->email,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                
                Log::info('Newsletter sent', ['sent' => $sent, 'failed' => $failed]);
            }
        } catch (\Exception $e) {
            Log::error('Newsletter sending failed', ['error' => $e->getMessage()]);
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    /**
     * Send simple welcome email with voucher
     */
    public function sendSimpleWelcomeEmail(NewsletterSubscription $subscription)
    {
        try {
            $voucherCode = 'WELCOMETVM';
            
            $html = $this->getWelcomeEmailTemplate($subscription, $voucherCode);
            
            Mail::send([], [], function ($message) use ($subscription, $html) {
                $message->to($subscription->email, $subscription->name)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('💻 Chào mừng bạn đến với NextTech!')
                    ->html($html);
            });
            
            Log::info('Welcome email sent', ['email' => $subscription->email]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'email' => $subscription->email,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Get welcome email HTML template
     */
    private function getWelcomeEmailTemplate($subscription, $voucherCode)
    {
        $unsubscribeUrl = $subscription->unsubscribe_url;
        $name = $subscription->name ?: 'bạn';
        
        return <<<HTML
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chào mừng đến với NextTech</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: white; font-size: 32px; font-weight: bold;">💻 NextTech</h1>
                            <p style="margin: 10px 0 0 0; color: rgba(255,255,255,0.9); font-size: 16px;">Laptop & Công Nghệ</p>
                        </td>
                    </tr>
                    
                    <!-- Welcome Message -->
                    <tr>
                        <td style="padding: 40px 30px; text-align: center;">
                            <h2 style="margin: 0 0 20px 0; color: #333; font-size: 28px;">Chào mừng {$name}! 🎉</h2>
                            <p style="margin: 0 0 30px 0; color: #666; font-size: 16px; line-height: 1.6;">
                                Cảm ơn bạn đã đăng ký nhận tin từ NextTech! Chúng tôi rất vui được đồng hành cùng bạn trong hành trình khám phá công nghệ.
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Voucher Code -->
                    <tr>
                        <td style="padding: 0 30px 40px 30px;">
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; padding: 30px; text-align: center;">
                                <p style="margin: 0 0 15px 0; color: white; font-size: 18px; font-weight: bold;">🎁 Quà tặng chào mừng</p>
                                <div style="background: white; border-radius: 10px; padding: 20px; margin: 0 0 15px 0;">
                                    <p style="margin: 0 0 10px 0; color: #667eea; font-size: 14px; font-weight: 600;">MÃ GIẢM GIÁ</p>
                                    <p style="margin: 0; color: #333; font-size: 32px; font-weight: bold; letter-spacing: 3px;">{$voucherCode}</p>
                                </div>
                                <p style="margin: 0; color: rgba(255,255,255,0.9); font-size: 14px;">Giảm 10% cho đơn hàng đầu tiên</p>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Benefits -->
                    <tr>
                        <td style="padding: 0 30px 40px 30px;">
                            <h3 style="margin: 0 0 20px 0; color: #333; font-size: 20px; text-align: center;">Lợi ích khi đăng ký</h3>
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="font-size: 32px; margin-bottom: 10px;">🔥</div>
                                        <p style="margin: 0; color: #333; font-weight: 600; font-size: 14px;">Ưu đãi độc quyền</p>
                                        <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Khuyến mãi đặc biệt</p>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="font-size: 32px; margin-bottom: 10px;">🆕</div>
                                        <p style="margin: 0; color: #333; font-weight: 600; font-size: 14px;">Sản phẩm mới</p>
                                        <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Cập nhật liên tục</p>
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <div style="font-size: 32px; margin-bottom: 10px;">💡</div>
                                        <p style="margin: 0; color: #333; font-weight: 600; font-size: 14px;">Tips hữu ích</p>
                                        <p style="margin: 5px 0 0 0; color: #666; font-size: 12px;">Tư vấn chuyên sâu</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- CTA Button -->
                    <tr>
                        <td style="padding: 0 30px 40px 30px; text-align: center;">
                            <a href="http://localhost:8000/products" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-weight: bold; font-size: 16px;">Khám phá ngay</a>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background: #f8f9fa; padding: 30px; text-align: center; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 10px 0; color: #666; font-size: 14px;">
                                <strong>NextTech</strong> - Laptop & Công Nghệ
                            </p>
                            <p style="margin: 0 0 15px 0; color: #999; font-size: 12px;">
                                Email: support@nexttech.com | Hotline: 1900-xxxx
                            </p>
                            <p style="margin: 0; color: #999; font-size: 11px;">
                                <a href="{$unsubscribeUrl}" style="color: #667eea; text-decoration: none;">Hủy đăng ký</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Get newsletter statistics
     */
    public function getNewsletterStats()
    {
        return [
            'total_subscribers' => NewsletterSubscription::count(),
            'active_subscribers' => NewsletterSubscription::active()->count(),
            'unsubscribed' => NewsletterSubscription::unsubscribed()->count(),
            'recent_subscribers' => NewsletterSubscription::active()->recent(30)->count(),
        ];
    }
}
