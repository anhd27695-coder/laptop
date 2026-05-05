<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPointsController extends Controller
{
    /**
     * Display points management dashboard
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by points range
        if ($request->has('min_points') && $request->min_points !== null) {
            $query->where('points', '>=', $request->min_points);
        }
        if ($request->has('max_points') && $request->max_points !== null) {
            $query->where('points', '<=', $request->max_points);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'points');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $users = $query->paginate(20);

        // Statistics
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_points' => User::where('role', 'user')->sum('points'),
            'avg_points' => User::where('role', 'user')->avg('points'),
            'users_with_points' => User::where('role', 'user')->where('points', '>', 0)->count(),
        ];

        return view('admin.points.index', compact('users', 'stats'));
    }

    /**
     * Update points for a single user
     */
    public function update(Request $request, $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        $validated = $request->validate([
            'points' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $oldPoints = $user->points;
        $user->points = $validated['points'];
        $user->save();

        // Create notification
        $pointsDiff = $validated['points'] - $oldPoints;
        if ($pointsDiff != 0) {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'points',
                'title' => $pointsDiff > 0 ? '🎁 Bạn nhận được điểm thưởng!' : '⚠️ Điểm thưởng đã được điều chỉnh',
                'message' => $validated['reason'] ?? 'Admin đã cập nhật điểm thưởng của bạn',
                'link' => route('profile'),
                'icon' => '⭐',
                'is_read' => false,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', "Cập nhật điểm cho {$user->name} thành công!");
    }

    /**
     * Bulk update points
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'action' => 'required|in:add,subtract,set',
            'points' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $users = User::whereIn('id', $validated['user_ids'])->get();
        $count = 0;

        foreach ($users as $user) {
            $oldPoints = $user->points;
            
            switch ($validated['action']) {
                case 'add':
                    $user->points += $validated['points'];
                    break;
                case 'subtract':
                    $user->points = max(0, $user->points - $validated['points']);
                    break;
                case 'set':
                    $user->points = $validated['points'];
                    break;
            }

            $user->save();

            // Create notification
            $pointsDiff = $user->points - $oldPoints;
            if ($pointsDiff != 0) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'points',
                    'title' => $pointsDiff > 0 ? '🎁 Bạn nhận được điểm thưởng!' : '⚠️ Điểm thưởng đã được điều chỉnh',
                    'message' => $validated['reason'] ?? 'Admin đã cập nhật điểm thưởng của bạn',
                    'link' => route('profile'),
                    'icon' => '⭐',
                    'is_read' => false,
                ]);
            }

            $count++;
        }

        return redirect()
            ->back()
            ->with('success', "Đã cập nhật điểm cho {$count} người dùng!");
    }

    /**
     * Reset all points
     */
    public function resetAll(Request $request)
    {
        $validated = $request->validate([
            'confirm' => 'required|in:RESET',
        ]);

        User::where('role', 'user')->update(['points' => 0]);

        return redirect()
            ->back()
            ->with('success', 'Đã reset điểm của tất cả người dùng về 0!');
    }
}
