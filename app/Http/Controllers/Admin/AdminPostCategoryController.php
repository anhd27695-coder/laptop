<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPostCategoryController extends Controller
{
    public function index()
    {
        $categories = PostCategory::withCount('posts')->orderBy('name')->paginate(15);
        return view('admin.post_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.post_categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        PostCategory::create($validated);

        return redirect()->route('admin.post-categories.index')
            ->with('success', 'Danh mục tin đã được tạo.');
    }

    public function edit(PostCategory $post_category)
    {
        return view('admin.post_categories.edit', ['category' => $post_category]);
    }

    public function update(Request $request, PostCategory $post_category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        if ($post_category->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $post_category->update($validated);

        return redirect()->route('admin.post-categories.index')
            ->with('success', 'Danh mục tin đã được cập nhật.');
    }

    public function destroy(PostCategory $post_category)
    {
        if ($post_category->posts()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục đang có bài viết.');
        }

        $post_category->delete();

        return redirect()->route('admin.post-categories.index')
            ->with('success', 'Đã xóa danh mục tin.');
    }
}
