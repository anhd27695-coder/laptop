<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostComment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostCommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless($post->is_published && $post->published_at !== null, 404);

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:2000',
        ]);

        PostComment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Bình luận của bạn đã được đăng.');
    }

    public function destroy(PostComment $postComment)
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        if ($postComment->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $postComment->delete();

        return back()->with('success', 'Đã xóa bình luận.');
    }
}
