@extends('layouts.admin')

@section('title', 'Chi tiết khách hàng')

@section('header_title', 'Chi tiết khách hàng')
@section('header_subtitle', $customer->name)

@section('content')
<div class="p-6">
    {{-- Back Button --}}
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Quay lại danh sách
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Customer Info --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                {{-- Avatar --}}
                <div class="text-center mb-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4">
                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $customer->name }}</h3>
                    <p class="text-sm text-gray-500">ID: #{{ $customer->id }}</p>
                </div>

                {{-- Contact Info --}}
                <div class="space-y-4 mb-6">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-medium text-gray-900">{{ $customer->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500">Số điện thoại</p>
                            <p class="text-sm font-medium text-gray-900">{{ $customer->phone ?? 'Chưa có' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500">Địa chỉ</p>
                            <p class="text-sm font-medium text-gray-900">{{ $customer->address ?? 'Chưa có' }}</p>
                            <p class="text-xs text-gray-500">{{ $customer->city ?? '' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div class="flex-1">
                            <p class="text-xs text-gray-500">Ngày đăng ký</p>
                            <p class="text-sm font-medium text-gray-900">{{ $customer->created_at->format('d/m/Y H:i') }}</p>
                            <p class="text-xs text-gray-500">{{ $customer->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Points --}}
                <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-4 mb-6 border border-yellow-200">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-700">Điểm thưởng</p>
                        <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-900">{{ number_format($customer->points) }}</p>
                    
                    {{-- Update Points Form --}}
                    <form action="{{ route('admin.customers.update-points', $customer->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="space-y-2">
                            <input type="number" 
                                   name="points" 
                                   value="{{ $customer->points }}" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                                   min="0">
                            <input type="text" 
                                   name="reason" 
                                   placeholder="Lý do (tùy chọn)" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">
                            <button type="submit" class="w-full px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors">
                                Cập nhật điểm
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Actions --}}
                <div class="space-y-2">
                    <a href="{{ route('admin.customers.edit', $customer->id) }}" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Chỉnh sửa thông tin
                    </a>
                    
                    <form action="{{ route('admin.customers.destroy', $customer->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Xóa khách hàng
                        </button>
                    </form>
                </div>

                {{-- Personalized Voucher --}}
                <div class="mt-6 bg-indigo-50 rounded-xl p-4 border border-indigo-200">
                    <h4 class="text-sm font-semibold text-indigo-900 mb-3">Tạo voucher cá nhân hóa</h4>
                    <form action="{{ route('admin.customers.personalized-voucher', $customer->id) }}" method="POST" class="space-y-2">
                        @csrf
                        <div class="grid grid-cols-2 gap-2">
                            <select name="type" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm">
                                <option value="percentage">%</option>
                                <option value="fixed">VNĐ</option>
                            </select>
                            <input type="number" name="value" min="1" step="1" value="10" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm" placeholder="Giá trị">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_order_value" min="0" step="1000" value="0" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm" placeholder="Đơn tối thiểu">
                            <input type="number" name="max_discount" min="0" step="1000" value="100000" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm" placeholder="Giảm tối đa">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="days_valid" min="1" max="90" value="14" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm" placeholder="Số ngày hiệu lực">
                            <input type="text" name="description" class="px-3 py-2 border border-indigo-200 rounded-lg text-sm" placeholder="Mô tả">
                        </div>
                        <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors text-sm">
                            Tạo voucher & gửi thông báo
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Statistics & Orders --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Statistics Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Xếp hạng</p>
                    <div class="flex items-center gap-2">
                        @if($stats['ranking'] <= 3)
                            @if($stats['ranking'] == 1)
                                <span class="text-2xl">🥇</span>
                            @elseif($stats['ranking'] == 2)
                                <span class="text-2xl">🥈</span>
                            @else
                                <span class="text-2xl">🥉</span>
                            @endif
                        @endif
                        <p class="text-2xl font-bold text-purple-600">#{{ $stats['ranking'] }}</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Điểm tích lũy</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($stats['points']) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Tổng đơn hàng</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Sản phẩm đã mua</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products_bought'] ?? 0 }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Đã hoàn thành</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['completed_orders'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Đang xử lý</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['pending_orders'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Đã hủy</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['cancelled_orders'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Tổng chi tiêu</p>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($stats['total_spent'], 0, ',', '.') }}₫</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Giá trị TB</p>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($stats['average_order_value'], 0, ',', '.') }}₫</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Đăng nhập</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['login_count'] ?? 0 }}</p>
                    @if(!empty($stats['last_login_at']))
                        <p class="text-xs text-gray-500 mt-1">Gần nhất: {{ $stats['last_login_at']->diffForHumans() }}</p>
                    @endif
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                    <p class="text-sm text-gray-500 mb-1">Hạng / Nhóm</p>
                    <p class="text-lg font-bold text-gray-900">{{ $stats['tier'] ?? 'Bronze' }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $stats['segment'] ?? 'Bình thường' }}</p>
                </div>
            </div>

            {{-- Insights + Trend --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Insight hành vi</h3>
                    <div class="space-y-3 text-sm text-gray-700">
                        @if(!empty($stats['top_category']?->name))
                            <p><span class="font-semibold">Danh mục quan tâm:</span> {{ $stats['top_category']->name }}</p>
                        @else
                            <p class="text-gray-500">Chưa đủ dữ liệu để xác định danh mục quan tâm.</p>
                        @endif
                        @if(!empty($stats['top_brand']?->name))
                            <p><span class="font-semibold">Thương hiệu quan tâm:</span> {{ $stats['top_brand']->name }}</p>
                        @endif
                        @if(!empty($stats['personalized_messages']) && is_array($stats['personalized_messages']))
                            <div class="pt-3 border-t border-gray-100">
                                <p class="font-semibold text-gray-900 mb-2">Tóm tắt</p>
                                <ul class="space-y-1">
                                    @foreach($stats['personalized_messages'] as $msg)
                                        <li>• {{ $msg }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Doanh thu theo tháng (6 tháng)</h3>
                        <span class="text-xs text-gray-500">Đơn thành công</span>
                    </div>
                    <canvas id="revenueTrendChart" height="140"></canvas>
                </div>
            </div>

            {{-- Recently viewed --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Sản phẩm đã tương tác (xem gần đây)</h3>
                    <span class="text-xs text-gray-500">{{ ($stats['recently_viewed_products'] ?? collect())->count() }} sản phẩm</span>
                </div>
                @if(($stats['recently_viewed_products'] ?? collect())->isEmpty())
                    <p class="text-sm text-gray-500">Chưa có dữ liệu xem sản phẩm gần đây.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($stats['recently_viewed_products'] as $p)
                            <a href="{{ route('products.show', $p->slug) }}" target="_blank" class="border border-gray-100 rounded-xl overflow-hidden hover:shadow-sm transition">
                                <div class="aspect-square bg-gray-50">
                                    @if($p->main_image)
                                        <img src="{{ asset('storage/' . $p->main_image) }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="p-3">
                                    <p class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $p->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $p->brand?->name }} @if($p->brand && $p->category) • @endif {{ $p->category?->name }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Orders List --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Lịch sử đơn hàng</h3>
                </div>
                <div class="divide-y divide-gray-200">
                    @forelse($customer->orders as $order)
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-lg font-semibold text-blue-600 hover:text-blue-800">
                                        {{ $order->order_number }}
                                    </a>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">{{ number_format($order->total, 0, ',', '.') }}₫</p>
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'shipped' => 'bg-purple-100 text-purple-800',
                                            'delivered' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Chờ xử lý',
                                            'processing' => 'Đang xử lý',
                                            'shipped' => 'Đang giao',
                                            'delivered' => 'Đã giao',
                                            'cancelled' => 'Đã hủy',
                                        ];
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    {{ $order->items->count() }} sản phẩm
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    {{ ucfirst($order->payment_method) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-lg font-medium">Chưa có đơn hàng nào</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script type="application/json" id="revenueTrendPayload">
        {!! json_encode(['labels' => $trend['labels'] ?? [], 'data' => $trend['data'] ?? []], JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script>
        (function () {
            const el = document.getElementById('revenueTrendChart');
            if (!el) return;

            const payloadEl = document.getElementById('revenueTrendPayload');
            const payload = payloadEl ? JSON.parse(payloadEl.textContent || '{}') : {};
            const labels = Array.isArray(payload.labels) ? payload.labels : [];
            const data = Array.isArray(payload.data) ? payload.data : [];

            new Chart(el, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Doanh thu',
                        data,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => new Intl.NumberFormat('vi-VN').format(ctx.parsed.y) + '₫'
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: (v) => new Intl.NumberFormat('vi-VN').format(v)
                            }
                        }
                    }
                }
            });
        })();
    </script>
@endpush
