@extends('customer.layout')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Success Message -->
        <div class="text-center mb-5">
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
            </div>
            <h2 class="mb-3">Pesanan Berhasil Dibuat!</h2>
            <p class="lead text-muted">Terima kasih atas pesanan Anda. Pesanan Anda sedang diproses.</p>
        </div>

        <!-- Order Details -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-receipt me-2"></i>Detail Pesanan
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted mb-2">Nomor Pesanan</h6>
                        <h4 class="text-primary">{{ $order->order_number }}</h4>
                        <small class="text-muted">Simpan nomor ini untuk melacak pesanan Anda</small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted mb-2">Meja</h6>
                        <h4><span class="badge bg-info">Meja {{ $order->table->table_number }}</span></h4>
                        <small class="text-muted">Kapasitas: {{ $order->table->capacity }} orang</small>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <h6 class="mb-3">Informasi Pelanggan</h6>
                    <p class="mb-1">
                        <i class="bi bi-person me-2"></i>
                        <strong>{{ $order->customer_name }}</strong>
                    </p>
                    @if($order->notes)
                        <p class="mb-0">
                            <i class="bi bi-chat-left-text me-2"></i>
                            {{ $order->notes }}
                        </p>
                    @endif
                </div>

                <hr>

                <h6 class="mb-3">Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->menu->name }}</strong><br>
                                        <small class="text-muted">{{ $item->menu->category->name }}</small>
                                        @if($item->notes)
                                            <br><small class="text-info">
                                                <i class="bi bi-info-circle me-1"></i>{{ $item->notes }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                    @if($order->discount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Diskon</span>
                            <strong class="text-danger">-Rp {{ number_format($order->discount, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total</h5>
                        <h5 class="text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>Status Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item {{ $order->status === 'pending' ? 'active' : 'completed' }}">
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
                            <small class="text-muted">Pesanan sedang disiapkan</small>
                        </div>
                    </div>
                    <div class="timeline-item {{ $order->status === 'completed' ? 'active' : '' }}">
                        <div class="timeline-icon">
                            <i class="bi bi-check-all"></i>
                        </div>
                        <div class="timeline-content">
                            <h6>Selesai</h6>
                            <small class="text-muted">Pesanan siap disajikan</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Pesanan Anda sedang diproses oleh staff kami. Silakan menunggu di meja yang telah dipilih.
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
            <a href="{{ route('customer.track', $order->order_number) }}" class="btn btn-primary btn-lg">
                <i class="bi bi-search me-2"></i>Lacak Pesanan
            </a>
            <a href="{{ route('customer.home') }}" class="btn btn-outline-secondary btn-lg">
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
@endsection
