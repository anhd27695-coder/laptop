<nav class="glass-effect sticky top-0 z-[100] border-b border-gray-200 isolate overflow-visible">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 md:gap-4 lg:gap-5 min-h-16 py-2 md:py-0 w-full min-w-0">
            
            <!-- Left: Logo + Navigation -->
            <div class="flex items-center gap-3 lg:gap-5 min-w-0 flex-shrink-0">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2 flex-shrink-0 group">
                    <!-- NextTech Logo — chiều cao khớp thanh nav để nhường chỗ cho ô tìm kiếm -->
                    <div class="relative">
                        <img src="{{ asset('images/logo.png') }}" alt="NextTech Logo" class="h-9 md:h-10 w-auto group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="hidden sm:flex flex-col leading-tight">
                        <span class="text-lg md:text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                            NextTech
                        </span>
                        <span class="hidden xl:block text-[10px] text-gray-500 -mt-0.5">Công nghệ hàng đầu</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-4 xl:space-x-5 min-w-0">
                    <a href="{{ route('home') }}" class="nav-link">
                        Trang chủ
                    </a>
                    <a href="{{ route('products.index') }}" class="nav-link">
                        Sản phẩm
                    </a>
                    <a href="{{ route('posts.index') }}" class="nav-link">
                        Tin tức
                    </a>
                    
                    <!-- Categories Dropdown -->
                    <div class="relative group">
                        <button class="nav-link flex items-center">
                            Danh mục
                            <svg class="w-4 h-4 ml-1 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-2 border border-gray-100 z-[105]">
                            @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                                <a href="{{ route('products.category', $category->slug) }}" 
                                   class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <a href="{{ route('lucky-wheel') }}" class="nav-link flex items-center gap-1">
                        <span class="text-lg">🎡</span>
                        Vòng quay
                    </a>
                    
                    <a href="{{ route('contact') }}" class="nav-link">
                        Liên hệ
                    </a>
                </div>
            </div>

            <!-- Center: Search Bar (Desktop) — flex-1 + min-w-0 để không bị logo/menu ép hẹp -->
            <div class="hidden md:block flex-1 min-w-0 basis-0 max-w-none px-1 lg:px-3">
                <form action="{{ route('products.search') }}" method="GET" class="relative group w-full max-w-3xl mx-auto" id="navbar-search-form-desktop" autocomplete="off">
                    <input type="text"
                           name="q"
                           id="navbar-search-input-desktop"
                           placeholder="Tìm kiếm laptop, phụ kiện..."
                           class="search-input pr-3 py-2.5 md:py-3 text-sm md:text-[15px]"
                           autocomplete="off"
                           aria-autocomplete="list"
                           aria-controls="navbar-search-dropdown-desktop">
                    <button type="submit" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600 transition-colors" aria-label="Tìm kiếm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <!-- Dropdown rộng hơn ô input khi cần: căn giữa theo form, min ~min(36rem, 100vw) -->
                    <div id="navbar-search-dropdown-desktop"
                         class="hidden absolute left-1/2 top-full z-[120] mt-2 max-h-[min(24rem,70vh)] w-[min(36rem,calc(100vw-2rem))] -translate-x-1/2 overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900 sm:w-[min(42rem,calc(100vw-2rem))]"
                         role="listbox"
                         aria-label="Gợi ý sản phẩm"></div>
                </form>
            </div>
            
            <!-- Right: Cart + User Menu -->
            <div class="flex items-center flex-shrink-0 gap-2 md:gap-2.5">

                <!-- Theme toggle -->
                <button
                    type="button"
                    class="icon-btn"
                    data-theme-endpoint="@auth{{ route('preferences.theme') }}@endauth"
                    data-theme-toggle
                    data-theme-storage="theme"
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
                
                <!-- Compare -->
                <button
                    type="button"
                    class="relative p-2 text-gray-700 hover:text-blue-600 transition-colors dark:text-slate-200 dark:hover:text-slate-100"
                    onclick="event.preventDefault(); event.stopPropagation(); return window.nexttechCompare && window.nexttechCompare.open();"
                    aria-label="So sánh sản phẩm"
                    title="So sánh"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span
                        id="nexttech-compare-badge"
                        class="absolute -top-1 -right-1 bg-blue-600 text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-semibold hidden"
                    >0</span>
                </button>

                <!-- Cart -->
                @auth
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-700 hover:text-blue-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @php
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->count();
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-blue-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Notifications Bell -->
                    <div class="relative" x-data="{ open: false, unreadCount: 0, notifications: [] }" 
                         x-init="
                            fetch('/notifications/unread')
                                .then(res => res.json())
                                .then(data => {
                                    unreadCount = data.unreadCount;
                                    notifications = data.notifications;
                                });
                            setInterval(() => {
                                fetch('/notifications/unread')
                                    .then(res => res.json())
                                    .then(data => {
                                        unreadCount = data.unreadCount;
                                        notifications = data.notifications;
                                    });
                            }, 30000); // Refresh every 30 seconds
                         ">
                        <button @click="open = !open" class="relative p-2 text-gray-700 hover:text-blue-600 transition-colors dark:text-slate-200 dark:hover:text-slate-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span x-show="unreadCount > 0" 
                                  x-text="unreadCount" 
                                  class="absolute -top-0.5 -right-0.5 bg-red-600 text-white text-[10px] rounded-full w-3 h-3 flex items-center justify-center font-semibold">
                            </span>
                        </button>
                        
                        <!-- Dropdown -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-96 bg-white rounded-xl shadow-xl border border-gray-100 z-[110] dark:bg-slate-900 dark:border-slate-800"
                             style="display: none;">
                            
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between dark:border-slate-800">
                                <h3 class="font-semibold text-gray-900 dark:text-slate-100">Thông báo</h3>
                                <span x-show="unreadCount > 0" 
                                      x-text="unreadCount + ' mới'" 
                                      class="text-xs text-blue-600 font-medium">
                                </span>
                            </div>
                            
                            <div class="overflow-y-auto" style="max-height: 500px;">
                                <template x-if="notifications.length === 0">
                                    <div class="px-4 py-8 text-center text-gray-500 dark:text-slate-400">
                                        <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="text-sm">Chưa có thông báo nào</p>
                                    </div>
                                </template>
                                
                                <template x-for="notification in notifications" :key="notification.id">
                                    <a :href="notification.link || '#'" 
                                       class="block px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-b-0 dark:hover:bg-slate-800/60 dark:border-slate-800/60">
                                        <div class="flex items-start gap-3">
                                            <span class="text-2xl flex-shrink-0" x-text="notification.icon"></span>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-slate-100" x-text="notification.title"></p>
                                                <p class="text-xs text-gray-600 mt-1 line-clamp-2 dark:text-slate-300" x-text="notification.message"></p>
                                                <p class="text-xs text-gray-400 mt-1 dark:text-slate-500" x-text="new Date(notification.created_at).toLocaleString('vi-VN')"></p>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                            
                            <div class="px-4 py-2 border-t border-gray-100 dark:border-slate-800">
                                <a href="/notifications" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                                    Xem tất cả →
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" class="relative p-2 text-gray-700 hover:text-red-500 transition-colors dark:text-slate-200 dark:hover:text-red-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        @php
                            $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count();
                        @endphp
                        @if($wishlistCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-semibold">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                @endauth
                
                <!-- User Menu -->
                @auth
                    <div class="relative group">
                        <button class="flex items-center space-x-2 p-2 rounded-full hover:bg-gray-100 transition-colors dark:hover:bg-slate-800/60">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white font-medium text-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-2 z-[105] dark:bg-slate-900 dark:border dark:border-slate-800">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-slate-800">
                                <p class="text-sm font-medium text-gray-900 dark:text-slate-100">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                Tài khoản
                            </a>
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                Đơn hàng
                            </a>
                            <a href="{{ route('contact.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                📋 Lịch sử liên hệ
                            </a>
                            <a href="{{ route('vouchers.my-vouchers') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                🎟️ Voucher của tôi
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                Yêu thích
                            </a>
                            <div class="px-4 py-2 border-t border-gray-100 dark:border-slate-800">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-700 font-medium dark:text-slate-200">Điểm của tôi</span>
                                    <span class="px-2 py-0.5 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs font-bold rounded-full">
                                        {{ auth()->user()->points ?? 0 }} ⭐
                                    </span>
                                </div>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors dark:text-slate-200 dark:hover:bg-slate-800/60">
                                    Quản trị
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50 transition-colors dark:hover:bg-slate-800/60">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors dark:text-slate-200 dark:hover:text-slate-100">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm px-4 py-2">
                        Đăng ký
                    </a>
                @endauth
                
                <!-- Mobile menu button -->
                <button onclick="toggleMobileMenu()" class="lg:hidden p-2 text-gray-700 dark:text-slate-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Search -->
        <div class="md:hidden pb-3 w-full">
            <form action="{{ route('products.search') }}" method="GET" class="relative w-full" id="navbar-search-form-mobile" autocomplete="off">
                <input type="text"
                       name="q"
                       id="navbar-search-input-mobile"
                       placeholder="Tìm kiếm sản phẩm..."
                       class="w-full pl-11 pr-4 py-3 text-[15px] bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-800 dark:border-slate-600 dark:text-slate-100"
                       autocomplete="off"
                       aria-autocomplete="list"
                       aria-controls="navbar-search-dropdown-mobile">
                <button type="submit" class="absolute left-3.5 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-600" aria-label="Tìm kiếm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
                <div id="navbar-search-dropdown-mobile"
                     class="hidden absolute left-0 right-0 top-full z-[120] mt-2 max-h-[min(22rem,65vh)] w-full overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900"
                     role="listbox"
                     aria-label="Gợi ý sản phẩm"></div>
            </form>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden border-t border-gray-200 bg-white dark:bg-slate-900 dark:border-slate-800">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-blue-600 dark:text-slate-200 dark:hover:text-slate-100">Trang chủ</a>
            <a href="{{ route('products.index') }}" class="block py-2 text-gray-700 hover:text-blue-600 dark:text-slate-200 dark:hover:text-slate-100">Sản phẩm</a>
            <a href="{{ route('posts.index') }}" class="block py-2 text-gray-700 hover:text-blue-600 dark:text-slate-200 dark:hover:text-slate-100">Tin tức</a>
            <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-blue-600 dark:text-slate-200 dark:hover:text-slate-100">Liên hệ</a>
        </div>
    </div>
</nav>

<script type="application/json" id="navbar-search-config">
{!! json_encode([
    'suggestionsUrl' => route('products.search.suggestions'),
    'productShowBase' => url('/products'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}
</script>
<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
}
// Ép repaint để tránh navbar/content bị đè khi chuyển trang hoặc tab
function forceNavRepaint() {
    requestAnimationFrame(function() {
        var nav = document.querySelector('nav.glass-effect');
        var main = document.querySelector('main');
        if (nav) { nav.offsetHeight; }
        if (main) { main.offsetHeight; }
    });
}
document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'visible') { forceNavRepaint(); }
});
// Khi dùng nút Back/Forward (bfcache) Chrome có thể vẽ sai layer
window.addEventListener('pageshow', function(ev) {
    if (ev.persisted) { forceNavRepaint(); }
});
document.addEventListener('DOMContentLoaded', forceNavRepaint);

(function () {
    var cfgEl = document.getElementById('navbar-search-config');
    var cfg = cfgEl ? JSON.parse(cfgEl.textContent) : { suggestionsUrl: '', productShowBase: '' };
    var suggestionsUrl = cfg.suggestionsUrl || '';
    var productShowBase = cfg.productShowBase || '';

    function formatVnd(n) {
        if (n === null || n === undefined || n === '') return '';
        var num = typeof n === 'number' ? n : parseFloat(n);
        if (!isFinite(num)) return '';
        return new Intl.NumberFormat('vi-VN').format(num) + '₫';
    }

    function initSmartSearch(inputId, dropdownId) {
        var input = document.getElementById(inputId);
        var dropdown = document.getElementById(dropdownId);
        if (!input || !dropdown) return;

        var timer = null;
        var controller = null;
        var debounceMs = 280;

        function close() {
            dropdown.classList.add('hidden');
            dropdown.innerHTML = '';
        }

        function renderLoading() {
            dropdown.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500 dark:text-slate-400 flex items-center gap-2">' +
                '<span class="inline-block w-4 h-4 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></span> Đang tìm…</div>';
            dropdown.classList.remove('hidden');
        }

        function renderItems(items) {
            if (!items.length) {
                dropdown.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500 dark:text-slate-400">Không có gợi ý phù hợp</div>';
                dropdown.classList.remove('hidden');
                return;
            }
            var html = items.map(function (p) {
                var img = p.main_image
                    ? '<img src="' + String(p.main_image).replace(/"/g, '&quot;') + '" alt="" class="h-16 w-16 sm:h-[4.5rem] sm:w-[4.5rem] flex-shrink-0 rounded-xl object-contain bg-gray-50 p-1 dark:bg-slate-800">'
                    : '<div class="h-16 w-16 sm:h-[4.5rem] sm:w-[4.5rem] flex-shrink-0 rounded-xl bg-gray-100 dark:bg-slate-800"></div>';
                var brand = p.brand ? '<span class="text-[11px] font-semibold uppercase tracking-wide text-blue-600 dark:text-blue-400">' + escapeHtml(p.brand) + '</span>' : '';
                var href = productShowBase + '/' + encodeURIComponent(p.slug);
                return '<a role="option" href="' + href + '" class="flex gap-3 sm:gap-4 px-3 sm:px-4 py-3 hover:bg-gray-50 dark:hover:bg-slate-800/80 border-b border-gray-100 dark:border-slate-800 last:border-0">' +
                    img +
                    '<div class="min-w-0 flex-1 py-0.5">' + brand +
                    '<div class="font-medium text-gray-900 dark:text-slate-100 line-clamp-2 text-sm sm:text-[15px] leading-snug">' + escapeHtml(p.name) + '</div>' +
                    '<div class="mt-1 text-sm font-bold text-blue-700 dark:text-blue-300">' + formatVnd(p.price) + '</div>' +
                    '</div></a>';
            }).join('');
            dropdown.innerHTML = html;
            dropdown.classList.remove('hidden');
        }

        function escapeHtml(s) {
            if (!s) return '';
            var d = document.createElement('div');
            d.textContent = s;
            return d.innerHTML;
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            var q = input.value.trim();
            if (q.length < 2) {
                close();
                return;
            }
            timer = setTimeout(function () {
                if (controller) controller.abort();
                controller = new AbortController();
                renderLoading();
                fetch(suggestionsUrl + '?q=' + encodeURIComponent(q), {
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                })
                    .then(function (r) {
                        if (!r.ok) throw new Error('bad');
                        return r.json();
                    })
                    .then(function (data) {
                        renderItems(data.products || []);
                    })
                    .catch(function () {
                        if (controller && controller.signal.aborted) return;
                        dropdown.innerHTML = '<div class="px-4 py-3 text-sm text-red-600">Không tải được gợi ý. Thử lại sau.</div>';
                        dropdown.classList.remove('hidden');
                    });
            }, debounceMs);
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });

        document.addEventListener('click', function (e) {
            var form = input.closest('form');
            if (form && !form.contains(e.target)) close();
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initSmartSearch('navbar-search-input-desktop', 'navbar-search-dropdown-desktop');
        initSmartSearch('navbar-search-input-mobile', 'navbar-search-dropdown-mobile');
    });
})();
</script>
