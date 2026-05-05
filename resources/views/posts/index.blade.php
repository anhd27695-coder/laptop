@extends('layouts.app')

@section('title', 'Tin tức — NextTech')
@section('meta_description', 'Tin tức, mẹo hay và cập nhật từ NextTech')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <div class="text-center mb-10">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-slate-100 tracking-tight">Tin tức &amp; blog</h1>
        <p class="mt-2 text-gray-600 dark:text-slate-400 max-w-2xl mx-auto">Cập nhật sản phẩm, khuyến mãi và kiến thức công nghệ.</p>
    </div>

    <div class="flex flex-wrap gap-2 justify-center mb-10">
        <a href="{{ route('posts.index') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-200 border border-gray-200 dark:border-slate-700 hover:border-blue-400' }}">
            Tất cả
        </a>
        @foreach($categories as $c)
            <a href="{{ route('posts.index', ['category' => $c->slug]) }}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors {{ request('category') === $c->slug ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-900 text-gray-700 dark:text-slate-200 border border-gray-200 dark:border-slate-700 hover:border-blue-400' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    @if($posts->isEmpty())
        <div class="text-center py-20 text-gray-500 dark:text-slate-400">Chưa có bài viết nào.</div>
    @else
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="group bg-white dark:bg-slate-900 rounded-2xl border border-gray-100 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-lg hover:border-blue-200 dark:hover:border-blue-900 transition-all">
                    <a href="{{ route('posts.show', $post) }}" class="block aspect-video bg-gray-100 dark:bg-slate-800 overflow-hidden">
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Chưa có ảnh</div>
                        @endif
                    </a>
                    <div class="p-5">
                        @if($post->category)
                            <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wide">{{ $post->category->name }}</span>
                        @endif
                        <h2 class="mt-2 text-lg font-semibold text-gray-900 dark:text-slate-100 line-clamp-2">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600 dark:hover:text-blue-400">{{ $post->title }}</a>
                        </h2>
                        <p class="mt-2 text-sm text-gray-600 dark:text-slate-400 line-clamp-3">{{ Str::limit(strip_tags($post->content), 140) }}</p>
                        <div class="mt-4 flex items-center justify-between text-xs text-gray-500 dark:text-slate-500">
                            <span>{{ $post->published_at?->translatedFormat('d/m/Y') }}</span>
                            <span class="text-blue-600 dark:text-blue-400 font-medium">Đọc tiếp →</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($posts->hasPages())
            <div class="mt-12 flex justify-center">{{ $posts->links() }}</div>
        @endif
    @endif
</div>
@endsection
