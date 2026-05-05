@extends('layouts.app')

@section('title', 'Lịch sử liên hệ')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
                📋 Lịch sử liên hệ
            </h1>
            <p class="text-gray-600 text-lg">
                Xem tất cả tin nhắn liên hệ và phản hồi từ chúng tôi
            </p>
        </div>

        <!-- Contact History -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

            @if($contacts->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($contacts as $contact)
                    <div class="p-6 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Contact Info -->
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-semibold text-sm">
                                                {{ substr($contact->name, 0, 1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ $contact->subject }}
                                        </h3>
                                        <p class="text-sm text-gray-500">
                                            {{ $contact->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if($contact->status === 'unread')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Chưa đọc
                                            </span>
                                        @elseif($contact->status === 'read')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Đã đọc
                                            </span>
                                        @elseif($contact->status === 'replied')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Đã phản hồi
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Contact Message -->
                                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                                    <p class="text-gray-700 whitespace-pre-line">
                                        {{ $contact->message }}
                                    </p>
                                </div>

                                <!-- Related Notifications (Admin Replies) -->
                                @php
                                    $relatedNotifications = $contact->notifications;
                                @endphp

                                @if($relatedNotifications->count() > 0)
                                    <div class="space-y-3">
                                        <h4 class="text-sm font-medium text-gray-900 flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                            </svg>
                                            Phản hồi từ Admin
                                        </h4>

                                        @foreach($relatedNotifications as $notification)
                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0">
                                                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                                        <span class="text-white text-xs">📧</span>
                                                    </div>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <h5 class="text-sm font-medium text-green-900">
                                                            {{ $notification->title }}
                                                        </h5>
                                                        <span class="text-xs text-green-600">
                                                            {{ $notification->created_at->format('d/m/Y H:i') }}
                                                        </span>
                                                    </div>
                                                    <p class="text-sm text-green-800">
                                                        {{ $notification->message }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @else
                                    @if($contact->status === 'replied')
                                        <div class="text-sm text-gray-500 italic">
                                            Đang chờ phản hồi từ admin...
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="bg-gray-50 px-6 py-4">
                    {{ $contacts->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">
                        Chưa có tin nhắn liên hệ nào
                    </h3>
                    <p class="text-gray-500 mb-6">
                        Bạn chưa gửi tin nhắn liên hệ nào đến chúng tôi.
                    </p>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                        Gửi tin nhắn liên hệ
                    </a>
                </div>
            @endif
        </div>

        <!-- Back to Contact -->
        <div class="text-center mt-8">
            <a href="{{ route('contact') }}"
               class="inline-flex items-center px-6 py-3 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Quay lại trang liên hệ
            </a>
        </div>
    </div>
</div>
@endsection