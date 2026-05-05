@extends('layouts.admin')

@section('title', 'Sửa bài viết')

@section('header_title', 'Sửa bài viết')
@section('header_subtitle', Str::limit($post->title, 60))

@section('content')
<div class="p-6">
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg dark:bg-red-900/20 dark:border-red-800 dark:text-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 dark:bg-slate-900 dark:border-slate-800">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Tiêu đề *</label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}" class="input-field" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Nội dung *</label>
                        <textarea name="content" rows="16" class="input-field font-mono text-sm" required>{{ old('content', $post->content) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 dark:bg-slate-900 dark:border-slate-800">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Đăng bài</h3>
                <label class="flex items-center gap-2 mb-4">
                    <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-blue-600" @checked(old('is_published', $post->is_published))>
                    <span class="text-sm text-gray-700 dark:text-slate-300">Đang xuất bản</span>
                </label>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Danh mục *</label>
                    <select name="post_category_id" class="input-field" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('post_category_id', $post->post_category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 dark:bg-slate-900 dark:border-slate-800">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-slate-100 mb-4">Ảnh đại diện</h3>
                @if($post->thumbnail)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" class="w-full rounded-lg">
                    </div>
                @endif
                <input type="file" name="thumbnail" accept="image/*" id="thumbIn" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700">
                <div id="thumbPrev" class="mt-4 hidden">
                    <img src="" alt="" class="w-full rounded-lg">
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Cập nhật</button>
                <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm rounded-lg dark:bg-slate-800 dark:text-slate-200">Hủy</a>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
document.getElementById('thumbIn')?.addEventListener('change', function(e) {
    var prev = document.getElementById('thumbPrev');
    var f = e.target.files[0];
    if (f) {
        var r = new FileReader();
        r.onload = function(ev) { prev.querySelector('img').src = ev.target.result; prev.classList.remove('hidden'); };
        r.readAsDataURL(f);
    } else prev.classList.add('hidden');
});
</script>
@endpush
@endsection
