<!DOCTYPE html>
<html lang="vi" data-admin-theme="{{ auth()->check() ? (auth()->user()->admin_theme ?? '') : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard - NextTech')</title>

    <script>
        (function () {
            try {
                var serverTheme = document.documentElement.getAttribute('data-admin-theme') || null;
                var stored = localStorage.getItem('admin-theme');
                var theme = stored || serverTheme || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                if (theme === 'dark') document.documentElement.classList.add('dark');
            } catch (e) {}
        })();
    </script>

    <script>
        window.__nexttechToggleTheme = function (btn) {
            try {
                var isDark = document.documentElement.classList.contains('dark');
                var next = isDark ? 'light' : 'dark';
                document.documentElement.classList.toggle('dark', next === 'dark');

                var storageKey = (btn && btn.getAttribute && btn.getAttribute('data-theme-storage')) || 'admin-theme';
                try { localStorage.setItem(storageKey, next); } catch (e) {}

                var sun = btn && btn.querySelector ? btn.querySelector('[data-theme-icon=\"sun\"]') : null;
                var moon = btn && btn.querySelector ? btn.querySelector('[data-theme-icon=\"moon\"]') : null;
                if (sun) sun.style.display = next === 'dark' ? 'none' : '';
                if (moon) moon.style.display = next === 'dark' ? '' : 'none';

                var url = btn && btn.getAttribute ? btn.getAttribute('data-theme-endpoint') : '';
                if (url) {
                    var meta = document.querySelector('meta[name=csrf-token]');
                    var csrf = meta ? meta.getAttribute('content') : '';
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrf || '',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ theme: next }),
                    }).catch(function () {});
                }
            } catch (e) {}
            return false;
        };
    </script>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
    
    <style>
        /* Styles moved to app.css */
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900 dark:bg-slate-950 dark:text-slate-100">
    
    <div class="flex h-screen overflow-hidden">
        
        <!-- Sidebar - Fixed -->
        <aside class="w-72 bg-white border-r border-gray-200 flex-shrink-0 flex flex-col dark:bg-slate-900 dark:border-slate-800">
            <!-- Logo - Fixed at top -->
            <div class="flex items-center px-6 py-5 border-b border-gray-100 flex-shrink-0 dark:border-slate-800">
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.png') }}" alt="NextTech Logo" class="h-12 w-auto" style="transform: scale(1.6);">
                    <span class="text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent dark:from-slate-100 dark:to-slate-300">NextTech</span>
                </div>
            </div>
            
            <!-- Navigation - Scrollable -->
            <nav class="flex-1 py-4 overflow-y-auto">

                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Sản phẩm</span>
                </a>
                
                <a href="{{ route('admin.categories.index') }}" class="sidebar-link group {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <span>Danh mục</span>
                </a>
                
                <a href="{{ route('admin.brands.index') }}" class="sidebar-link group {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span>Thương hiệu</span>
                </a>

                <a href="{{ route('admin.post-categories.index') }}" class="sidebar-link group {{ request()->routeIs('admin.post-categories.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Danh mục tin</span>
                </a>

                <a href="{{ route('admin.posts.index') }}" class="sidebar-link group {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Bài viết tin</span>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link group {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Đơn hàng</span>
                </a>
                
                <a href="{{ route('admin.reviews.index') }}" class="sidebar-link group {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <span>Đánh giá</span>
                </a>
                
                <a href="{{ route('admin.customers.index') }}" class="sidebar-link group {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Khách hàng</span>
                </a>

                <a href="{{ route('admin.points.index') }}" class="sidebar-link group {{ request()->routeIs('admin.points.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span>Quản lý điểm</span>
                </a>

                <a href="{{ route('admin.reports.revenue') }}" class="sidebar-link group {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>Báo cáo doanh thu</span>
                </a>
                
                <a href="{{ route('admin.statistics') }}" class="sidebar-link group {{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                    </svg>
                    <span>Thống kê</span>
                </a>
                
                <a href="{{ route('admin.vouchers.index') }}" class="sidebar-link group {{ request()->routeIs('admin.vouchers.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                    </svg>
                    <span>Voucher</span>
                </a>

                <a href="{{ route('admin.flash-sales.index') }}" class="sidebar-link group {{ request()->routeIs('admin.flash-sales.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>Flash Sale</span>
                </a>

                <a href="{{ route('admin.contacts.index') }}" class="sidebar-link group {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Tin nhắn</span>
                    @php
                        $unreadCount = \App\Models\Contact::unread()->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="ml-auto px-2 py-0.5 text-xs font-semibold bg-blue-600 text-white rounded-full">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
                
                <a href="{{ route('admin.notifications.index') }}" class="sidebar-link group {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Thông báo</span>
                </a>
            </nav>
            
            <!-- User Info - Fixed at bottom -->
            <div class="p-4 border-t border-gray-100 flex-shrink-0 bg-gray-50 dark:border-slate-800 dark:bg-slate-900/60">
                <div class="flex items-center space-x-3 px-2">
                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-md">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate dark:text-slate-100">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate dark:text-slate-400">Admin</p>
                    </div>
                    <button class="p-1.5 hover:bg-gray-200 rounded-lg transition-colors dark:hover:bg-slate-800" type="button">
                        <svg class="w-4 h-4 text-gray-400 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </aside>
        
        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Header -->
            <header class="relative z-10 nav-glass">
                <div class="px-8 py-4 relative">
                    <div class="flex items-center justify-between">
                        
                        {{-- Page Title --}}
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">@yield('header_title')</h1>
                            <p class="text-sm text-gray-500 hidden md:block mt-0.5">@yield('header_subtitle')</p>
                        </div>
                        
                        <!-- Right Side Actions -->
                        <div class="flex items-center space-x-3">

                            <!-- Theme toggle -->
                            <button
                                type="button"
                                class="icon-btn"
                                data-theme-endpoint="{{ route('admin.preferences.theme') }}"
                                data-theme-toggle
                                data-theme-storage="admin-theme"
                                aria-label="Chuyển giao diện"
                                title="Sáng / Tối"
                                onclick="event.preventDefault(); event.stopPropagation(); return window.__nexttechToggleTheme && window.__nexttechToggleTheme(this);"
                            >
                                <svg data-theme-icon="sun" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414M16.95 16.95l1.414 1.414M7.05 7.05L5.636 5.636M12 8a4 4 0 100 8 4 4 0 000-8z" />
                                </svg>
                                <svg data-theme-icon="moon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                                </svg>
                            </button>
                            
                            <!-- Notifications -->
                            <button class="icon-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span class="dot bg-rose-500 animate-pulse"></span>
                            </button>
                            
                            <!-- Settings -->
                            <button class="icon-btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>

                            <!-- Divider -->
                            <div class="h-8 w-px bg-gray-200/80 mx-1 dark:bg-slate-700/70"></div>
                            
                            <!-- User Menu -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center space-x-3 px-3 py-2 rounded-xl border border-gray-200/70 bg-white/80 hover:border-blue-200 hover:bg-blue-50/60 transition-all duration-200 shadow-sm dark:border-slate-700/70 dark:bg-slate-900/70 dark:hover:bg-slate-800/70 dark:hover:border-slate-600">
                                    <div class="w-9 h-9 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-inner">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <div class="hidden lg:block text-left">
                                        <p class="text-sm font-semibold text-gray-700 dark:text-slate-200">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-slate-400">Administrator</p>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-400 hidden lg:block dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                
                                <div x-show="open" 
                                     @click.away="open = false"
                                     x-transition:enter="transition ease-out duration-100"
                                     x-transition:enter-start="transform opacity-0 scale-95"
                                     x-transition:enter-end="transform opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="transform opacity-100 scale-100"
                                     x-transition:leave-end="transform opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50 dark:bg-slate-900 dark:border-slate-800"
                                     style="display: none;">
                                    
                                    <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-800">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-slate-100">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5 dark:text-slate-400">{{ auth()->user()->email }}</p>
                                    </div>

                                    <a href="{{ route('home') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                        <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                        Xem website
                                    </a>
                                    <a href="{{ route('profile') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                        <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Tài khoản của tôi
                                    </a>
                                    
                                    <div class="border-t border-gray-100 my-2 dark:border-slate-800"></div>
                                    
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            Đăng xuất
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6 dark:bg-slate-950">
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js - pin version -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    @stack('scripts')
    
    <script>
    (function() {
        function resetBodyScroll() {
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
        window.addEventListener('pageshow', resetBodyScroll);
        document.addEventListener('DOMContentLoaded', resetBodyScroll);
    })();
    </script>

    
</body>
</html>
