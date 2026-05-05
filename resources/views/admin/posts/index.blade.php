@extends('layouts.admin')

@section('title', 'Bài viết tin tức')

@section('header_title', 'Bài viết tin tức')
@section('header_subtitle', 'Quản lý nội dung blog')

@section('content')
<div class="p-6">
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg dark:bg-green-900/20 dark:border-green-800 dark:text-green-200">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg dark:bg-red-900/20 dark:border-red-800 dark:text-red-200">{{ session('error') }}</div>
    @endif

    <form method="GET" class="flex flex-wrap gap-3 items-end mb-6">
        <div>
            <label class="block text-xs font-medium text-gray-600 dark:text-slate-400 mb-1">Lọc danh mục</label>
            <select name="category" class="input-field min-w-[200px]" onchange="this.form.submit()">
                <option value="">Tất cả</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="flex justify-between items-center mb-6">
        <div class="text-sm text-gray-600 dark:text-slate-400">Tổng: <span class="font-semibold">{{ $posts->total() }}</span> bài</div>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Viết bài mới
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden dark:bg-slate-900 dark:border-slate-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-800">
                <thead class="bg-gray-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-slate-300 uppercase">Bài viết</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-slate-300 uppercase">Danh mục</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-slate-300 uppercase">Xuất bản</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 dark:text-slate-300 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-800">
                    @forelse($posts as $post)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($post->thumbnail)
                                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" class="w-14 h-14 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="w-14 h-14 rounded-lg bg-gray-100 dark:bg-slate-800 shrink-0"></div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 dark:text-slate-100 line-clamp-1">{{ $post->title }}</div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400">{{ $post->author->name ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $post->category->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $post->is_published ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : 'bg-gray-100 text-gray-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $post->is_published ? 'Đã đăng' : 'Nháp' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('posts.show', $post) }}" target="_blank" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg dark:text-slate-400 dark:hover:bg-slate-800" title="Xem">↗</a>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg dark:hover:bg-blue-900/30">Sửa</a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Xóa bài viết?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg dark:hover:bg-red-900/30">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-slate-400">Chưa có bài viết.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-800">{{ $posts->links() }}</div>
        @endif
    </div>
</div>
@endsection
