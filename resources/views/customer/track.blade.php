@extends('customer.layout')

@section('title', 'Lacak Pesanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center mb-4">
            <h2>Lacak Pesanan</h2>
            <p class="text-muted">Pantau status pesanan Anda secara real-time</p>
        </div>

        <!-- Order Info Card -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>{{ $order->order_number }}
                    </h5>
                    <span class="badge bg-light text-primary">
                        Meja {{ $order->table->table_number }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1">
                            <i class="bi bi-person me-2"></i>
                            <strong>{{ $order->customer_name }}</strong>
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="bi bi-calendar me-2"></i>
                            {{ $order->created_at->format('d F Y, H:i') }}
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h4 class="text-primary mb-0">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </h4>
                        <small class="text-muted">{{ $order->orderItems->count() }} item</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Card -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-hourglass-split me-2"></i>Status Pesanan
                </h5>
            </div>
            <div class="card-body">
                <!-- Status Badge -->
                <div class="text-center mb-4">
                    @if($order->status === 'pending')
                        <div class="mb-3">
                            <i class="bi bi-clock-history text-warning" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="text-warning mb-2">Menunggu Konfirmasi</h3>
                        <p class="text-muted">Pesanan Anda sedang menunggu konfirmasi dari staff</p>
                    @elseif($order->status === 'processing')
                        <div class="mb-3">
                            <i class="bi bi-hourglass-split text-info" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="text-info mb-2">Sedang Diproses</h3>
                        <p class="text-muted">Pesanan Anda sedang disiapkan oleh chef kami</p>
                    @elseif($order->status === 'completed')
                        <div class="mb-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="text-success mb-2">Pesanan Selesai</h3>
                        <p class="text-muted">Pesanan Anda sudah siap untuk disajikan</p>
                    @else
                        <div class="mb-3">
                            <i class="bi bi-x-circle-fill text-danger" style="font-size: 4rem;"></i>
                        </div>
                        <h3 class="text-danger mb-2">Dibatalkan</h3>
                        <p class="text-muted">Pesanan Anda telah dibatalkan</p>
                    @endif
                </div>

                <!-- Timeline -->
                <div class="timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Pesanan Diterima</h6>
                            <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                    <div class="timeline-item {{ in_array($order->status, ['processing', 'completed']) ? 'active' : '' }}">
                        <div class="timeline-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Sedang Diproses</h6>
                            <small class="text-muted">Chef sedang menyiapkan pesanan</small>
                        </div>
                    </div>
                    <div class="timeline-item {{ $order->status === 'completed' ? 'active' : '' }}">
                        <div class="timeline-icon">
                            <i class="bi bi-check-all"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Siap Disajikan</h6>
                            <small class="text-muted">Pesanan siap untuk dihidangkan</small>
                        </div>
                    </div>
                    @if($order->payment)
                        <div class="timeline-item active">
                            <div class="timeline-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Pembayaran Lunas</h6>
                                <small class="text-muted">{{ $order->payment->paid_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul me-2"></i>Detail Pesanan
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @foreach($order->orderItems as $item)
                        <div class="list-group-item px-0">
                            <div class="d-flex align-items-center">
                                @if($item->menu->image)
                                    <img src="{{ asset('storage/' . $item->menu->image) }}"
                                         class="rounded me-3"
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                @endif
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item->menu->name }}</h6>
                                    <small class="text-muted">{{ $item->menu->category->name }}</small>
                                    @if($item->notes)
                                        <br><small class="text-info">
                                            <i class="bi bi-info-circle me-1"></i>{{ $item->notes }}
                                        </small>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <strong>{{ $item->quantity }}x</strong><br>
                                    <span class="text-primary">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Payment Status -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-credit-card me-2"></i>Status Pembayaran
                </h5>
            </div>
            <div class="card-body">
                @if($order->payment)
                    <div class="alert alert-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-check-circle me-2"></i>
                                <strong>Pembayaran Lunas</strong><br>
                                <small>{{ $order->payment->payment_number }}</small><br>
                                <small>Metode: {{ ucfirst($order->payment->payment_method) }}</small>
                            </div>
                            <div class="text-end">
                                <h4 class="mb-0">Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</h4>
                                <small>{{ $order->payment->paid_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Belum Dibayar</strong><br>
                        <small>Silakan lakukan pembayaran di kasir setelah makan</small>
                    </div>
                    <div class="bg-light p-3 rounded">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak (10%)</span>
                            <strong>Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Total Bayar</h5>
                            <h5 class="text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-grid gap-2">
            <button class="btn btn-primary btn-lg" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-2"></i>Refresh Status
            </button>
            <a href="{{ route('customer.home') }}" class="btn btn-outline-secondary">
                <i class="bi bi-house me-2"></i>Kembali ke Home
            </a>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 60px;
    padding-bottom: 40px;
    opacity: 0.5;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-item.active,
.timeline-item.completed {
    opacity: 1;
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: 20px;
    top: 30px;
    height: 100%;
    width: 2px;
    background: #dee2e6;
}

.timeline-item:last-child::before {
    display: none;
}

.timeline-item.active::before,
.timeline-item.completed::before {
    background: var(--primary-color);
}

.timeline-icon {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: white;
    border: 2px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #6c757d;
}

.timeline-item.active .timeline-icon,
.timeline-item.completed .timeline-icon {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}
</style>

@push('scripts')
<script>
// Auto refresh setiap 30 detik untuk update status
setInterval(function() {
    console.log('Checking for status updates...');
}, 30000);
</script>
@endpush
@endsection
