@extends('layouts.app')

@section('title', 'Hủy đăng ký Newsletter')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            @if($success)
                <!-- Success State -->
                <div class="p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Đã hủy đăng ký thành công</h2>
                    <p class="text-gray-600 mb-6">
                        Bạn đã hủy đăng ký nhận tin từ NextTech. Chúng tôi rất tiếc khi phải chia tay bạn.
                    </p>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-blue-800">
                            💡 Bạn có thể đăng ký lại bất cứ lúc nào để nhận thông tin về sản phẩm mới và ưu đãi độc quyền!
                        </p>
                    </div>
                    
                    <div class="space-y-3">
                        <a href="{{ route('newsletter.form') }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all font-medium">
                            Đăng ký lại
                        </a>
                        <a href="{{ route('home') }}" 
                           class="block w-full bg-gray-100 text-gray-700 py-3 px-4 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                            Về trang chủ
                        </a>
                    </div>
                </div>
            @else
                <!-- Error State -->
                <div class="p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                        <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Không thể hủy đăng ký</h2>
                    <p class="text-gray-600 mb-6">
                        Link hủy đăng ký không hợp lệ hoặc đã hết hạn. Vui lòng thử lại hoặc liên hệ với chúng tôi.
                    </p>
                    
                    <div class="space-y-3">
                        <a href="{{ route('home') }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all font-medium">
                            Về trang chủ
                        </a>
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                Cần hỗ trợ? 
                <a href="mailto:support@nexttech.com" class="text-blue-600 hover:text-blue-700 font-medium">
                    Liên hệ với chúng tôi
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
