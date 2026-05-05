@extends('layouts.admin')

@section('title', 'Báo cáo doanh thu')

@section('header_title', 'Báo cáo doanh thu')
@section('header_subtitle', 'Thống kê và phân tích doanh thu')

@section('content')
<div class="p-6">
    {{-- Filter --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kỳ báo cáo</label>
                <select name="period" class="input-field" onchange="this.form.submit()">
                    <option value="day" {{ $period === 'day' ? 'selected' : '' }}>Theo ngày</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Theo tuần</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Theo tháng</option>
                    <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Theo năm</option>
                </select>
            </div>

            @if($period === 'day' || $period === 'month' || $period === 'week')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Năm</label>
                <select name="year" class="input-field" onchange="this.form.submit()">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ (int) $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            @endif

            @if($period === 'day' || $period === 'month')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tháng</label>
                <select name="month" class="input-field" onchange="this.form.submit()">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (int) $month === $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            @endif
        </form>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Tổng doanh thu</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_revenue'], 0, ',', '.') }}₫</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Tổng đơn hàng</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_orders']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Đơn hoàn thành</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($stats['completed_orders']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Đơn hủy</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($stats['cancelled_orders']) }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-sm text-gray-600 mb-1">Giá trị TB</p>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($stats['average_order_value'], 0, ',', '.') }}₫</p>
        </div>
    </div>

    {{-- Growth (theo tháng/năm đang chọn) --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <p class="text-xs text-gray-500 mb-2">{{ $stats['growth_compare_label'] ?? '' }}</p>
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-sm text-gray-600">Tăng trưởng doanh thu:</span>
            @if(!empty($stats['month_growth_from_zero']))
                <span class="text-lg font-bold text-blue-600">Tháng trước chưa có doanh thu (0₫) — không tính được %</span>
            @elseif($stats['month_growth'] !== null)
                <span class="text-lg font-bold {{ $stats['month_growth'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $stats['month_growth'] >= 0 ? '+' : '' }}{{ number_format($stats['month_growth'], 1) }}%
                </span>
            @else
                <span class="text-lg font-bold text-gray-600">—</span>
            @endif
        </div>
        <p class="text-xs text-gray-500 mt-2">
            DT tháng này: <strong>{{ number_format($stats['month_revenue_current'] ?? 0, 0, ',', '.') }}₫</strong>
            · Tháng trước: <strong>{{ number_format($stats['month_revenue_previous'] ?? 0, 0, ',', '.') }}₫</strong>
        </p>
    </div>

    {{-- Chart --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Biểu đồ doanh thu</h3>
        <canvas id="revenueChart" height="80"></canvas>
    </div>

    {{-- Top Products --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top 10 sản phẩm bán chạy</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sản phẩm</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Đã bán</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Doanh thu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($topProducts as $index => $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 text-right">{{ number_format($product->total_sold) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 text-right">{{ number_format($product->revenue, 0, ',', '.') }}₫</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="revenue-chart-data" type="application/json">
{!! json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const data = JSON.parse(document.getElementById('revenue-chart-data').textContent);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: data.map(item => item.label),
        datasets: [{
            label: 'Doanh thu (₫)',
            data: data.map(item => item.value),
            backgroundColor: 'rgba(59, 130, 246, 0.5)',
            borderColor: 'rgb(59, 130, 246)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.parsed.y !== null) {
                            label += new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.parsed.y);
                        }
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', { notation: 'compact' }).format(value) + '₫';
                    }
                }
            }
        }
    }
});
</script>
@endpush
@endsection
