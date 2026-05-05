<!DOCTYPE html>
<html lang="vi" data-theme="{{ auth()->check() ? (auth()->user()->theme_preference ?? 'light') : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'NextTech - Premium Laptop Store')</title>
    <meta name="description" content="@yield('meta_description', 'Cửa hàng laptop và phụ kiện cao cấp')">

    <script>
        (function () {
            try {
                var serverTheme = document.documentElement.getAttribute('data-theme') || null;
                var stored = localStorage.getItem('theme');
                // Ưu tiên localStorage → theme từ server (DB) → mặc định sáng (tránh nhảy sang tối theo OS sau redirect từ cổng thanh toán khi localStorage không đọc được)
                var theme = stored || serverTheme || 'light';
                if (theme === 'dark') document.documentElement.classList.add('dark');
                if (!stored && serverTheme) {
                    try { localStorage.setItem('theme', serverTheme); } catch (e) {}
                }
            } catch (e) {}
        })();
    </script>

    <script>
        window.__nexttechToggleTheme = function (btn) {
            try {
                var isDark = document.documentElement.classList.contains('dark');
                var next = isDark ? 'light' : 'dark';
                document.documentElement.classList.toggle('dark', next === 'dark');

                var storageKey = (btn && btn.getAttribute && btn.getAttribute('data-theme-storage')) || 'theme';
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
</head>
<body
    class="antialiased bg-gray-50 text-gray-900 dark:bg-slate-950 dark:text-slate-100"
    data-toast-success="{{ session()->has('success') ? e(session('success')) : '' }}"
    data-toast-error="{{ session()->has('error') ? e(session('error')) : '' }}"
>
    
    <!-- Navigation -->
    @include('layouts.partials.navbar')
    
    <!-- Main Content (z-0 để luôn nằm dưới navbar, tránh đè khi chuyển trang) -->
    <main class="min-h-screen relative z-0">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('layouts.partials.footer')
    
    <!-- Scripts -->
    @stack('scripts')
    
    <!-- Toast Component -->
    @include('components.toast')
    
    <!-- Compare Modal (Realtime table + highlight differences) -->
    @include('components.compare-modal')
    
    <!-- Confirm Modal -->
    @include('components.confirm-modal')
    
    <!-- Back to Top Button -->
    @include('components.back-to-top')
    
    <!-- Session Notifications -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            try {
                var success = document.body.getAttribute('data-toast-success') || '';
                var error = document.body.getAttribute('data-toast-error') || '';
                if (success) showToast(success, 'success');
                if (error) showToast(error, 'error');
            } catch (e) {}
        });
    </script>

    <!-- Chatbot Widget -->
    @include('components.chatbot')
    
    <!-- Social Contact Buttons -->
    @include('components.social-buttons')
    
    <!-- Alpine.js - pin version để tránh lỗi đè/đứng trang khi cập nhật CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <!-- Tránh body bị kẹt overflow:hidden (từ modal) khi Back/Forward hoặc chuyển trang -->
    <script>
    (function() {
        function resetBodyScroll() {
            document.body.style.overflow = '';
            document.documentElement.style.overflow = '';
        }
        window.addEventListener('pageshow', function(ev) {
            resetBodyScroll();
            if (ev.persisted) resetBodyScroll();
        });
        document.addEventListener('DOMContentLoaded', resetBodyScroll);
    })();
    </script>

    
</body>
</html>
