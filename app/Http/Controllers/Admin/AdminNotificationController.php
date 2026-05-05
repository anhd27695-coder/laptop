<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\User;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('user')
            ->latest()
            ->paginate(20);
            
        return view('admin.notifications.index', compact('notifications'));
    }
    
    public function create()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.notifications.create', compact('users'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'link' => 'nullable|url',
            'icon' => 'required|string|max:10',
        ]);
        
        // Send to all selected users
        foreach ($validated['user_ids'] as $userId) {
            Notification::create([
                'user_id' => $userId,
                'type' => $validated['type'],
                'title' => $validated['title'],
                'message' => $validated['message'],
                'link' => $validated['link'],
                'icon' => $validated['icon'],
                'is_read' => false,
            ]);
        }
        
        return redirect()->route('admin.notifications.index')
            ->with('success', 'Đã gửi thông báo đến ' . count($validated['user_ids']) . ' người dùng!');
    }
    
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
        
        return back()->with('success', 'Đã xóa thông báo!');
    }
}
