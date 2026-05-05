@extends('layouts.admin')

@section('title', 'Thêm danh mục tin')

@section('header_title', 'Thêm danh mục tin')
@section('header_subtitle', 'Tạo danh mục cho blog / tin tức')

@section('content')
<div class="p-6 max-w-2xl">
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg dark:bg-red-900/20 dark:border-red-800 dark:text-red-200">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.post-categories.store') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 dark:bg-slate-900 dark:border-slate-800">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">Tên danh mục *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="input-field" required placeholder="VD: Đánh giá sản phẩm, Khuyến mãi...">
        </div>
        <div class="mt-6 flex gap-3">
            <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">Tạo</button>
            <a href="{{ route('admin.post-categories.index') }}" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg dark:bg-slate-800 dark:text-slate-200">Hủy</a>
        </div>
    </form>
</div>
@endsection
