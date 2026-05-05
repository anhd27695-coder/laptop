<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Show contact form
     */
    public function index()
    {
        return view('contact.index');
    }

    /**
     * Submit contact form
     */
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'name.required' => 'Vui lòng nhập họ tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'subject.required' => 'Vui lòng nhập tiêu đề',
            'message.required' => 'Vui lòng nhập nội dung',
            'message.min' => 'Nội dung phải có ít nhất 10 ký tự',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng kiểm tra lại thông tin!',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Save to database
            $contact = \App\Models\Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'unread',
            ]);

            // Send email to admin only (no confirmation email to customer since replies are via notifications)
            Mail::send([], [], function ($message) use ($request) {
                $message->to('support@nexttech.com') // Thay bằng email admin thật
                    ->subject('Liên hệ mới từ ' . $request->name)
                    ->html($this->getContactEmailTemplate($request));
            });

            // Note: No confirmation email sent to customer - admin replies via notifications in contact history

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã liên hệ! Bạn có thể xem phản hồi từ chúng tôi trong phần Lịch sử liên hệ của tài khoản.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra, vui lòng thử lại sau!'
            ], 500);
        }
    }

    /**
     * Get contact email template for admin
     */
    private function getContactEmailTemplate($request)
    {
        $phone = $request->phone ?: 'Không cung cấp';
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; margin: 20px 0; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #667eea; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>💻 Liên hệ mới từ Website</h2>
        </div>
        <div class="content">
            <div class="field">
                <div class="label">Họ tên:</div>
                <div>{$request->name}</div>
            </div>
            <div class="field">
                <div class="label">Email:</div>
                <div>{$request->email}</div>
            </div>
            <div class="field">
                <div class="label">Số điện thoại:</div>
                <div>{$phone}</div>
            </div>
            <div class="field">
                <div class="label">Tiêu đề:</div>
                <div>{$request->subject}</div>
            </div>
            <div class="field">
                <div class="label">Nội dung:</div>
                <div>{$request->message}</div>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Get confirmation email template for customer
     */
    private function getConfirmationEmailTemplate($request)
    {
        $name = $request->name;
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: white; padding: 30px; border: 1px solid #e0e0e0; border-top: none; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>💻 NextTech</h2>
            <p>Cảm ơn bạn đã liên hệ!</p>
        </div>
        <div class="content">
            <p>Xin chào <strong>{$name}</strong>,</p>
            <p>Chúng tôi đã nhận được tin nhắn của bạn với nội dung:</p>
            <div style="background: #f5f5f5; padding: 15px; border-left: 4px solid #667eea; margin: 20px 0;">
                <strong>Tiêu đề:</strong> {$request->subject}<br>
                <strong>Nội dung:</strong> {$request->message}
            </div>
            <p>Đội ngũ NextTech sẽ phản hồi bạn trong thời gian sớm nhất (thường trong vòng 24 giờ).</p>
            <p>Trân trọng,<br><strong>NextTech Team</strong></p>
        </div>
        <div class="footer">
            <p>NextTech - Laptop & Công Nghệ<br>
            Email: support@nexttech.com | Hotline: 1900-xxxx</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Show contact history for authenticated user
     */
    public function history()
    {
        $user = auth()->user();
        
        // Get all contacts by this user's email
        $contacts = \App\Models\Contact::where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get all contact reply notifications for this user
        $notifications = \App\Models\Notification::where('user_id', $user->id)
            ->where('type', 'contact_reply')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('contact.history', compact('contacts', 'notifications'));
    }
}
