@extends('layouts.app')

@section('title', 'Thông tin tài khoản - NextTech')

@section('content')

<div class="bg-gray-50 min-h-screen">
    <div class="section-container py-8">
        <div class="max-w-4xl mx-auto">
            
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Thông tin tài khoản</h1>
                <p class="text-gray-600">Quản lý thông tin cá nhân và bảo mật tài khoản của bạn</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Sidebar Menu -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-bold text-2xl">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                                <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                            </div>
                        </div>
                        
                        <nav class="space-y-2">
                            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 text-blue-600 bg-blue-50 rounded-lg font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Thông tin cá nhân
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Đơn hàng của tôi
                            </a>
                            <a href="{{ route('cart.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Giỏ hàng
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">

                    {{-- Smart Profile Overview --}}
                    @if(isset($stats))
                        @php
                            $tier = $stats['tier'] ?? 'Bronze';
                            $tierColors = [
                                'Bronze' => 'from-amber-500 to-yellow-600',
                                'Silver' => 'from-slate-400 to-slate-600',
                                'Gold' => 'from-yellow-400 to-orange-500',
                            ];
                            $tierText = [
                                'Bronze' => 'text-amber-700 bg-amber-50 border-amber-200',
                                'Silver' => 'text-slate-700 bg-slate-50 border-slate-200',
                                'Gold' => 'text-orange-700 bg-orange-50 border-orange-200',
                            ];
                        @endphp

                        <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 mb-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900 mb-1">Hồ sơ thông minh</h2>
                                    <p class="text-sm text-gray-600">Tổng quan hành vi mua sắm và đề xuất cá nhân hóa</p>
                                </div>
                                <div class="shrink-0">
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm font-semibold {{ $tierText[$tier] ?? $tierText['Bronze'] }}">
                                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-r {{ $tierColors[$tier] ?? $tierColors['Bronze'] }}"></span>
                                        {{ $tier }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1">Tổng đơn hàng</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1">Tổng chi tiêu</p>
                                    <p class="text-lg font-bold text-gray-900">{{ number_format($stats['total_spent'], 0, ',', '.') }}₫</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1">Sản phẩm đã mua</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products_bought'] }}</p>
                                </div>
                                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                    <p class="text-xs text-gray-500 mb-1">Số lần đăng nhập</p>
                                    <p class="text-2xl font-bold text-gray-900">{{ $stats['login_count'] }}</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                                <div class="rounded-xl p-4 border {{ $tierText[$tier] ?? $tierText['Bronze'] }}">
                                    <p class="text-sm font-semibold mb-2">Gợi ý cá nhân hóa</p>
                                    <ul class="text-sm space-y-1.5">
                                        @foreach(($stats['personalized_messages'] ?? []) as $msg)
                                            <li class="flex gap-2">
                                                <span class="mt-0.5">•</span>
                                                <span>{{ $msg }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="bg-white rounded-xl p-4 border border-gray-200">
                                    <p class="text-sm font-semibold text-gray-900 mb-2">Ưu đãi theo hạng</p>
                                    <p class="text-sm text-gray-700">{{ $stats['tier_benefits']['discount_hint'] ?? '' }}</p>
                                    <p class="text-sm text-gray-700 mt-1">{{ $stats['tier_benefits']['free_shipping_hint'] ?? '' }}</p>
                                    @if(!empty($stats['top_category']?->name) || !empty($stats['top_brand']?->name))
                                        <div class="mt-3 pt-3 border-t border-gray-100 text-sm text-gray-700">
                                            @if(!empty($stats['top_category']?->name))
                                                <p><span class="font-semibold">Danh mục quan tâm:</span> {{ $stats['top_category']->name }}</p>
                                            @endif
                                            @if(!empty($stats['top_brand']?->name))
                                                <p class="mt-1"><span class="font-semibold">Thương hiệu quan tâm:</span> {{ $stats['top_brand']->name }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Recently viewed --}}
                            <div class="mt-6">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-sm font-semibold text-gray-900">Sản phẩm bạn xem gần đây</h3>
                                    <span class="text-xs text-gray-500">Tối đa {{ count($stats['recently_viewed_products'] ?? []) }} sản phẩm</span>
                                </div>

                                @if(($stats['recently_viewed_products'] ?? collect())->isEmpty())
                                    <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 text-sm text-gray-600">
                                        Chưa có sản phẩm xem gần đây. Hãy xem vài sản phẩm để hệ thống gợi ý tốt hơn.
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                        @foreach($stats['recently_viewed_products'] as $p)
                                            <a href="{{ route('products.show', $p->slug) }}" class="group bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-sm transition">
                                                <div class="aspect-square bg-gray-50">
                                                    @if($p->main_image)
                                                        <img src="{{ asset('storage/' . $p->main_image) }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform">
                                                    @endif
                                                </div>
                                                <div class="p-3">
                                                    <p class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $p->name }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">{{ $p->brand?->name }} @if($p->brand && $p->category) • @endif {{ $p->category?->name }}</p>
                                                    <p class="text-sm font-bold text-blue-600 mt-2">{{ number_format($p->final_price, 0, ',', '.') }}₫</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Profile Form -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Thông tin cá nhân</h2>
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-6">
                                <!-- Name -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                                    <input type="text" 
                                           name="name" 
                                           value="{{ old('name', auth()->user()->name) }}" 
                                           class="input-field @error('name') border-red-500 @enderror"
                                           required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" 
                                           name="email" 
                                           value="{{ old('email', auth()->user()->email) }}" 
                                           class="input-field @error('email') border-red-500 @enderror"
                                           required>
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                                    <input type="text" 
                                           name="phone" 
                                           value="{{ old('phone', auth()->user()->phone) }}" 
                                           class="input-field @error('phone') border-red-500 @enderror">
                                    @error('phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ</label>
                                    <textarea name="address" 
                                              rows="3" 
                                              class="input-field @error('address') border-red-500 @enderror">{{ old('address', auth()->user()->address) }}</textarea>
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <!-- City -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Thành phố</label>
                                        <input type="text" 
                                               name="city" 
                                               value="{{ old('city', auth()->user()->city) }}" 
                                               class="input-field @error('city') border-red-500 @enderror">
                                        @error('city')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-gray-200">
                                    <button type="submit" class="btn-primary">
                                        Cập nhật thông tin
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Change Password -->
                    <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 mt-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Đổi mật khẩu</h2>
                        
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-6">
                                <!-- Current Password -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu hiện tại</label>
                                    <input type="password" 
                                           name="current_password" 
                                           class="input-field @error('current_password') border-red-500 @enderror">
                                    @error('current_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- New Password -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                                    <input type="password" 
                                           name="new_password" 
                                           class="input-field @error('new_password') border-red-500 @enderror">
                                    @error('new_password')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                                    <input type="password" 
                                           name="new_password_confirmation" 
                                           class="input-field">
                                </div>

                                <div class="pt-4 border-t border-gray-200">
                                    <button type="submit" class="btn-primary">
                                        Đổi mật khẩu
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
