@extends('layouts.app')

@section('title', 'Đăng nhập - NextTech')

@section('content')

<div class="min-h-screen hero-gradient flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="card p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="NextTech Logo" class="h-16 w-auto" style="transform: scale(1.2);">
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">
                        NextTech
                    </span>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Đăng nhập</h2>
                <p class="mt-2 text-gray-600">Chào mừng bạn quay trở lại</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>
                    <input id="email" 
                           name="email" 
                           type="email" 
                           required 
                           autofocus
                           value="{{ old('email') }}"
                           class="input-field @error('email') border-red-500 @enderror"
                           placeholder="your@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mật khẩu
                    </label>
                    <div class="relative">
                        <input id="password" 
                               name="password" 
                               type="password" 
                               required
                               class="input-field @error('password') border-red-500 @enderror pr-12"
                               placeholder="••••••••">
                        <button type="button" 
                                onclick="togglePassword('password', 'passwordIcon')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg id="passwordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="remember" 
                               class="rounded text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-700">
                        Quên mật khẩu?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full btn-primary">
                    Đăng nhập
                </button>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Hoặc tiếp tục với</span>
                    </div>
                </div>

                <a href="{{ route('login.google') }}" class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-gray-300 rounded-full shadow-sm bg-white text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24">
                        <path d="M12.0003 20.45c4.6593 0 8.3604-3.8763 8.3604-8.5627 0-0.6698-0.0768-1.2982-0.1873-1.8982h-8.1731v3.5358h4.697c-0.1983 1.2588-0.8973 2.3787-1.8687 3.0903l-0.0163 0.1068 2.7686 2.146 0.1919 0.0192c1.7226-1.5878 2.709-3.9213 2.709-6.6713 0-0.4578-0.0416-0.8978-0.111-1.3323-0.0526-0.3292 0.3341-0.909 0.3341-0.909h-8.5146v3.7437l3.9678-3.0818c-0.9272-1.3932-2.3999-2.3831-4.3073-2.3831-3.414 0-6.1818 2.7678-6.1818 6.1818s2.7678 6.1818 6.1818 6.1818c3.0837 0 5.6178-2.2272 6.0954-5.1818h-2.1264c-0.4446 1.7778-2.0718 3.0909-4.0049 3.0909z" fill="currentColor" />
                        <path d="M12.5457 10.2366v3.5358h4.697c-0.1983 1.2588-0.8973 2.3787-1.8687 3.0903l2.9772 2.2718c1.7226-1.5878 2.709-3.9213 2.709-6.6713 0-0.4578-0.0416-0.8978-0.111-1.3323h-8.4035z" fill="#4285F4"/>
                        <path d="M2.9365 13.9184c-0.2709-0.8093-0.426-1.6706-0.426-2.5647 0-0.8941 0.1551-1.7554 0.426-2.5647l2.8716 2.2471c-0.2144 0.6401-0.3429 1.3386-0.3429 2.0739 0 0.7353 0.1284 1.4338 0.3429 2.0739l-2.8716 2.0845z" fill="#FBBC05"/>
                        <path d="M12.5457 4.9091c1.6881 0 3.2007 0.6014 4.3917 1.5835l3.2954-3.2954c-2.1386-1.9904-4.8878-3.1972-7.6871-3.1972-4.4716 0-8.2612 2.7678-9.6092 6.4444l2.8716 2.2471c0.9272-1.3932 2.3999-2.3831 4.3073-2.3831z" fill="#EA4335"/>
                        <path d="M12.5457 20.45c3.414 0 6.1818-2.7678 6.1818-6.1818 0-0.3292-0.024-0.6517-0.0694-0.9631l-2.9772 2.1289c-0.7818 0.5891-1.8909 0.925-3.1352 0.925-1.9331 0-3.5603-1.3131-4.0049-3.0909l-2.8716 2.0845c1.348 3.6766 5.1376 6.4444 9.6092 6.4444z" fill="#34A853"/>
                    </svg>
                    Đăng nhập bằng Google
                </a>

                <!-- Register Link -->
                <p class="text-center text-sm text-gray-600">
                    Chưa có tài khoản?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                        Đăng ký ngay
                    </a>
                </p>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
        `;
    } else {
        input.type = 'password';
        icon.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
        `;
    }
}
</script>
@endpush
