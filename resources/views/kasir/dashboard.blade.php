@extends('layouts.app')

@section('title', 'Dashboard Kasir')

@section('content')
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary position-relative">
            <i class="bi bi-receipt stat-icon"></i>
            <h6 class="text-white-50 mb-1">Pesanan Hari Ini</h6>
            <h2 class="mb-0">{{ $todayOrders }}</h2>
            <small class="text-white-50">Total pesanan masuk</small>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card bg-warning position-relative">
            <i class="bi bi-hourglass-split stat-icon"></i>
            <h6 class="text-white-50 mb-1">Menunggu Pembayaran</h6>
            <h2 class="mb-0">{{ $pendingPaymentOrders }}</h2>
            <small class="text-white-50">Perlu diproses</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-info position-relative">
            <i class="bi bi-check-circle stat-icon"></i>
            <h6 class="text-white-50 mb-1">Selesai Hari Ini</h6>
            <h2 class="mb-0">{{ $completedOrdersToday }}</h2>
            <small class="text-white-50">Pesanan dibayar</small>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <!-- Orders Pending Payment -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Pesanan Menunggu Pembayaran</span>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>No. Order</th>
                                    <th>Meja</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                    <tr>
                                        <td><strong>{{ $order->order_number }}</strong></td>
                                        <td><span class="badge bg-info">{{ $order->table->table_number }}</span></td>
                                        <td>{{ $order->customer_name ?? 'Guest' }}</td>
                                        <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                        <td>
                                            <a href="{{ route('admin.payments.create', ['order' => $order->id]) }}" class="btn btn-success btn-sm">
                                                <i class="bi bi-credit-card me-1"></i>Bayar
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle display-4"></i>
                        <p class="mt-2">Semua pesanan sudah dibayar!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Payments -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt-cutoff me-2"></i>Pembayaran Terbaru</span>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($recentPayments->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($recentPayments as $payment)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong>{{ $payment->order->order_number }}</strong><br>
                                    <small class="text-muted">
                                        <i class="bi bi-grid-3x3"></i> Meja {{ $payment->order->table->table_number }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <strong class="text-success">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong><br>
                                    <small class="text-muted">{{ $payment->created_at->diffForHumans() }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-receipt-cutoff display-4"></i>
                        <p class="mt-2">Belum ada pembayaran hari ini</p>
                    </div>
                @endif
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
    type: 'bar',
    data: {
        labels: revenueData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        }),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenueData.map(item => item.total),
            backgroundColor: 'rgba(75, 192, 192, 0.5)',
            borderColor: 'rgb(75, 192, 192)',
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
@endsection
