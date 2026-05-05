@extends('layouts.app')

@section('title', $post->title . ' — NextTech')
@section('meta_description', Str::limit(strip_tags($post->content), 160))

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <header class="mb-8">
        @if($post->category)
            <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400 hover:underline">{{ $post->category->name }}</a>
        @endif
        <h1 class="mt-2 text-3xl sm:text-4xl font-bold text-gray-900 dark:text-slate-100 tracking-tight">{{ $post->title }}</h1>
        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-slate-400">
            @if($post->author)
                <span>{{ $post->author->name }}</span>
                <span aria-hidden="true">·</span>
            @endif
            <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time>
        </div>
    </header>

    @if($post->thumbnail)
        <div class="mb-10 rounded-2xl overflow-hidden border border-gray-100 dark:border-slate-800 shadow-sm">
            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" class="w-full max-h-[420px] object-cover">
        </div>
    @endif

    <div class="text-base leading-relaxed text-gray-800 dark:text-slate-200 whitespace-pre-wrap break-words">{{ $post->content }}</div>

    @if($relatedPosts->isNotEmpty())
        <section class="mt-16 pt-12 border-t border-gray-200 dark:border-slate-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-slate-100 mb-6">Bài viết liên quan</h2>
            <div class="grid gap-6 sm:grid-cols-2">
                @foreach($relatedPosts as $r)
                    <a href="{{ route('posts.show', $r) }}" class="flex gap-4 p-4 rounded-xl border border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 hover:border-blue-200 dark:hover:border-blue-900 hover:shadow-md transition-all">
                        @if($r->thumbnail)
                            <img src="{{ asset('storage/' . $r->thumbnail) }}" alt="" class="w-24 h-24 rounded-lg object-cover shrink-0">
                        @else
                            <div class="w-24 h-24 rounded-lg bg-gray-100 dark:bg-slate-800 shrink-0"></div>
                        @endif
                        <div class="min-w-0">
                            <h3 class="font-semibold text-gray-900 dark:text-slate-100 line-clamp-2">{{ $r->title }}</h3>
                            <p class="text-xs text-gray-500 mt-2">{{ $r->published_at?->translatedFormat('d/m/Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-16 pt-12 border-t border-gray-200 dark:border-slate-800" id="comments">
        <h2 class="text-xl font-bold text-gray-900 dark:text-slate-100 mb-6">Bình luận ({{ $comments->count() }})</h2>

        @auth
            <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="mb-10">
                @csrf
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Viết bình luận</label>
                <textarea name="body" rows="4" class="w-full rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm text-gray-900 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Chia sẻ ý kiến của bạn..." required minlength="2" maxlength="2000">{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <button type="submit" class="mt-3 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Gửi bình luận</button>
            </form>
        @else
            <p class="mb-8 text-gray-600 dark:text-slate-400">
                <a href="{{ route('login') }}" class="text-blue-600 dark:text-blue-400 font-medium hover:underline">Đăng nhập</a>
                để bình luận.
            </p>
        @endauth

        <ul class="space-y-6">
            @forelse($comments as $comment)
                <li class="flex gap-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center text-sm font-bold shrink-0">
                        {{ strtoupper(substr($comment->user->name ?? '?', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-semibold text-gray-900 dark:text-slate-100">{{ $comment->user->name ?? 'Thành viên' }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="mt-1 text-gray-700 dark:text-slate-300 whitespace-pre-wrap">{{ $comment->body }}</p>
                        @auth
                            @if(auth()->id() === $comment->user_id || auth()->user()?->isAdmin())
                                <form action="{{ route('posts.comments.destroy', $comment) }}" method="POST" class="mt-2 inline" onsubmit="return confirm('Xóa bình luận?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Xóa</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </li>
            @empty
                <li class="text-gray-500 dark:text-slate-400 text-sm">Chưa có bình luận nào.</li>
            @endforelse
        </ul>
    </section>

    <div class="mt-12">
        <a href="{{ route('posts.index') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">← Quay lại danh sách tin</a>
    </div>
</article>
@endsection
