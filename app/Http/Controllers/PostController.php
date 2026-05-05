<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()
            ->with(['category', 'author'])
            ->orderByDesc('published_at');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->get('category'));
            });
        }

        $posts = $query->paginate(9)->appends(request()->query());
        $categories = PostCategory::orderBy('name')->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && $post->published_at !== null, 404);

        $post->load(['category', 'author']);
        $relatedPosts = $post->getRelatedPosts(4);
        $comments = $post->comments()->with('user')->get();

        return view('posts.show', compact('post', 'relatedPosts', 'comments'));
    }
}
