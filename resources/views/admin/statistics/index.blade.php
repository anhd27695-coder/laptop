@extends('layouts.admin')

@section('title', 'Thống kê')

@section('header_title', 'Thống kê')
@section('header_subtitle', 'Phân tích chi tiết hệ thống')

@section('content')
<div class="p-6">
    {{-- User & Product Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Tổng khách hàng</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($userStats['total_users']) }}</p>
            <p class="text-xs text-gray-500 mt-1">Mới tháng này: {{ $userStats['new_users_this_month'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Khách hàng hoạt động</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($userStats['active_users']) }}</p>
            <p class="text-xs text-gray-500 mt-1">30 ngày qua</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Sản phẩm đang bán</p>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($productStats['active_products']) }}</p>
            <p class="text-xs text-gray-500 mt-1">Tổng: {{ $productStats['total_products'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Hết hàng</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($productStats['out_of_stock']) }}</p>
            <p class="text-xs text-gray-500 mt-1">Sắp hết: {{ $productStats['low_stock'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Orders by Status --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Đơn hàng theo trạng thái</h3>
            <div style="height: 300px;">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>

        {{-- Orders by Payment Method --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Phương thức thanh toán</h3>
            <div style="height: 300px;">
                <canvas id="paymentMethodChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Daily Orders --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Đơn hàng 7 ngày qua</h3>
        <div style="height: 250px;">
            <canvas id="dailyOrdersChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Revenue by Category --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Doanh thu theo danh mục</h3>
            <div class="space-y-3">
                @foreach($revenueByCategory as $item)
                    @php
                        $maxRevenue = $revenueByCategory->max('revenue');
                        $percentage = $maxRevenue > 0 ? ($item->revenue / $maxRevenue) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-gray-700">{{ $item->name }}</span>
                            <span class="text-gray-900 font-semibold">{{ number_format($item->revenue, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Revenue by Brand --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 10 thương hiệu</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">#</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Thương hiệu</th>
                            <th class="px-4 py-2 text-right text-xs font-semibold text-gray-600">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($revenueByBrand as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ number_format($item->revenue, 0, ',', '.') }}₫</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Order Status Chart
const orderStatusCtx = document.getElementById('orderStatusChart');
if (orderStatusCtx) {
    const orderStatusData = @json($ordersByStatus);
    new Chart(orderStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Chờ xử lý', 'Đang xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'],
            datasets: [{
                data: [
                    orderStatusData['pending'] || 0,
                    orderStatusData['processing'] || 0,
                    orderStatusData['shipped'] || 0,
                    orderStatusData['delivered'] || 0,
                    orderStatusData['cancelled'] || 0
                ],
                backgroundColor: [
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Payment Method Chart
const paymentCtx = document.getElementById('paymentMethodChart');
if (paymentCtx) {
    const paymentData = @json($ordersByPayment);
    new Chart(paymentCtx, {
        type: 'pie',
        data: {
            labels: ['COD', 'MoMo', 'VNPay'],
            datasets: [{
                data: [
                    paymentData['cod'] || 0,
                    paymentData['momo'] || 0,
                    paymentData['vnpay'] || 0
                ],
                backgroundColor: [
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(34, 197, 94, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Daily Orders Chart
const dailyCtx = document.getElementById('dailyOrdersChart');
if (dailyCtx) {
    const dailyData = @json($dailyOrders);
    new Chart(dailyCtx, {
        type: 'line',
        data: {
            labels: dailyData.map(d => d.date),
            datasets: [{
                label: 'Số đơn hàng',
                data: dailyData.map(d => d.count),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}
</script>
@endpush
@endsection
