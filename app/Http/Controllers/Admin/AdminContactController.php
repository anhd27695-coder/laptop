<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    /**
     * Display list of contacts
     */
    public function index(Request $request)
    {
        $query = Contact::query()->recent();

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $contacts = $query->paginate(20);

        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::unread()->count(),
            'read' => Contact::read()->count(),
            'replied' => Contact::where('status', 'replied')->count(),
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    /**
     * Mark as read
     */
    public function markAsRead($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->markAsRead();

        return redirect()->back()->with('success', 'Đã đánh dấu là đã đọc');
    }

    /**
     * Mark as replied
     */
    public function markAsReplied($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->markAsReplied();

        return redirect()->back()->with('success', 'Đã đánh dấu là đã trả lời');
    }

    /**
     * Delete contact
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'Đã xóa tin nhắn');
    }

    /**
     * Bulk mark as read
     */
    public function bulkMarkAsRead(Request $request)
    {
        $ids = $request->ids;
        Contact::whereIn('id', $ids)->update([
            'status' => 'read',
            'read_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Đã đánh dấu đã đọc']);
    }

    /**
     * Bulk delete
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->ids;
        Contact::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa các tin nhắn đã chọn']);
    }

    /**
     * Reply to contact
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string|min:10',
        ]);

        $contact = Contact::findOrFail($id);

        // Find user by email
        $user = \App\Models\User::where('email', $contact->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản người dùng với email này!'
            ], 404);
        }

        try {
            // Create notification for user
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'contact_id' => $contact->id,
                'type' => 'contact_reply',
                'title' => '📧 Phản hồi từ NextTech',
                'message' => 'Admin đã trả lời tin nhắn liên hệ của bạn: "' . $contact->subject . '". ' . $request->reply_message,
                'link' => route('contact'),
                'icon' => '📧',
                'is_read' => false,
            ]);

            // Update contact status to replied
            $contact->update([
                'status' => 'replied',
                'replied_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Đã gửi thông báo phản hồi thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi thông báo: ' . $e->getMessage()
            ], 500);
        }
    }
}
