@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary position-relative">
            <i class="bi bi-receipt stat-icon"></i>
            <h6 class="text-white-50 mb-1">Total Pesanan</h6>
            <h2 class="mb-0">{{ $totalOrders }}</h2>
            <small class="text-white-50">Hari ini: {{ $todayOrders }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success position-relative">
            <i class="bi bi-cash-stack stat-icon"></i>
            <h6 class="text-white-50 mb-1">Pendapatan Bulan Ini</h6>
            <h2 class="mb-0">Rp {{ number_format($monthRevenue / 1000, 0) }}K</h2>
            <small class="text-white-50">Total: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning position-relative">
            <i class="bi bi-hourglass-split stat-icon"></i>
            <h6 class="text-white-50 mb-1">Pesanan Pending</h6>
            <h2 class="mb-0">{{ $pendingOrders }}</h2>
            <small class="text-white-50">Selesai: {{ $completedOrders }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-info position-relative">
            <i class="bi bi-grid-3x3 stat-icon"></i>
            <h6 class="text-white-50 mb-1">Meja Tersedia</h6>
            <h2 class="mb-0">{{ $availableTables }}/{{ $totalTables }}</h2>
            <small class="text-white-50">{{ $totalMenus }} Menu, {{ $totalCategories }} Kategori</small>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-receipt me-2"></i>Pesanan Terbaru
                    <span class="badge bg-success ms-2" id="dashboardRealtimeIndicator">
                        <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Live
                    </span>
                </span>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body" id="recentOrdersContainer">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm" id="recentOrdersTable">
                            <thead>
                                <tr>
                                    <th>No. Order</th>
                                    <th>Meja</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr onclick="window.location='{{ route('admin.orders.show', $order) }}'" style="cursor: pointer;" data-order-id="{{ $order->id }}">
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td><span class="badge bg-info">{{ $order->table->table_number }}</span></td>
                                        <td>{{ $order->orderItems->count() }} item</td>
                                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                        <td>
                                            @if($order->status === 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($order->status === 'processing')
                                                <span class="badge bg-info">Diproses</span>
                                            @elseif($order->status === 'completed')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox display-4"></i>
                        <p class="mt-2">Belum ada pesanan. <a href="{{ route('admin.orders.create') }}">Buat pesanan</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Popular Menus -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-star me-2"></i>Menu Terpopuler
            </div>
            <div class="card-body">
                @if($popularMenus->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($popularMenus as $menu)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong>{{ $menu->name }}</strong><br>
                                    <small class="text-muted">{{ $menu->category->name }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $menu->order_items_count }} order</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-star display-4"></i>
                        <p class="mt-2">Belum ada data penjualan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Revenue Chart -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up me-2"></i>Pendapatan 7 Hari Terakhir
            </div>
            <div class="card-body">
                @if($dailyRevenue->count() > 0)
                    <canvas id="revenueChart" height="80"></canvas>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-graph-up display-4"></i>
                        <p class="mt-2">Belum ada data pendapatan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-speedometer2 me-2"></i>Statistik Cepat
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Pendapatan Hari Ini</h6>
                    <h4 class="mb-0 text-success">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h4>
                </div>
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Total Menu</h6>
                    <h4 class="mb-0">{{ $totalMenus }}</h4>
                    <small class="text-muted">Dalam {{ $totalCategories }} kategori</small>
                </div>
                <hr>
                <div class="mb-3">
                    <h6 class="text-muted mb-1">Status Meja</h6>
                    <div class="progress mb-2" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: {{ $totalTables > 0 ? ($availableTables / $totalTables * 100) : 0 }}%">
                            {{ $availableTables }} Tersedia
                        </div>
                        <div class="progress-bar bg-danger" style="width: {{ $totalTables > 0 ? (($totalTables - $availableTables) / $totalTables * 100) : 0 }}%">
                            {{ $totalTables - $availableTables }} Terisi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($dailyRevenue->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
const revenueData = {!! json_encode($dailyRevenue) !!};

new Chart(ctx, {
    type: 'line',
    data: {
        labels: revenueData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        }),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenueData.map(item => item.total),
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endif

<script>
// Real-time dashboard updates
let lastDashboardOrderId = {{ $recentOrders->first()->id ?? 0 }};

function fetchDashboardOrders() {
    fetch('{{ route("admin.orders.index") }}?ajax=1&last_id=' + lastDashboardOrderId, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.newOrders && data.newOrders.length > 0) {
            // Update last order ID
            lastDashboardOrderId = data.newOrders[0].id;

            // Reload page to update stats and orders
            location.reload();
        }

        // Update indicator
        document.getElementById('dashboardRealtimeIndicator').classList.remove('bg-danger');
        document.getElementById('dashboardRealtimeIndicator').classList.add('bg-success');
    })
    .catch(error => {
        console.error('Error fetching dashboard orders:', error);
        document.getElementById('dashboardRealtimeIndicator').classList.remove('bg-success');
        document.getElementById('dashboardRealtimeIndicator').classList.add('bg-danger');
    });
}

// Poll every 10 seconds for dashboard
setInterval(fetchDashboardOrders, 10000);
setTimeout(fetchDashboardOrders, 10000);
</script>
@endsection
