@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-receipt me-2"></i>Detail Pesanan</span>
                <div>
                    <a href="{{ route('admin.orders.print', $order) }}" class="btn btn-primary btn-sm" target="_blank">
                        <i class="bi bi-printer me-1"></i>Print
                    </a>
                    @if(!$order->payment && $order->status !== 'cancelled')
                        <a href="{{ route('admin.payments.create', ['order' => $order->id]) }}" class="btn btn-success btn-sm">
                            <i class="bi bi-credit-card me-1"></i>Proses Pembayaran
                        </a>
                    @endif
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h5>{{ $order->order_number }}</h5>
                        <p class="text-muted mb-1">
                            <i class="bi bi-calendar me-1"></i>{{ $order->created_at->format('d F Y, H:i') }}
                        </p>
                        <p class="text-muted mb-1">
                            <i class="bi bi-grid-3x3 me-1"></i>Meja: <strong>{{ $order->table->table_number }}</strong>
                        </p>
                        @if($order->customer_name)
                            <p class="text-muted mb-1">
                                <i class="bi bi-person me-1"></i>Pelanggan: <strong>{{ $order->customer_name }}</strong>
                            </p>
                        @endif
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Status Pesanan</h6>
                        @if($order->status === 'pending')
                            <span class="badge bg-warning text-dark fs-6">Pending</span>
                        @elseif($order->status === 'processing')
                            <span class="badge bg-info fs-6">Diproses</span>
                        @elseif($order->status === 'completed')
                            <span class="badge bg-success fs-6">Selesai</span>
                        @else
                            <span class="badge bg-danger fs-6">Dibatalkan</span>
                        @endif

                        @if(!$order->payment && $order->status !== 'cancelled')
                            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mt-3">
                                @csrf
                                @method('PUT')
                                <select name="status" class="form-select form-select-sm mb-2" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>
                        @endif
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Item Pesanan</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $item->menu->name }}</strong>
                                        @if($item->notes)
                                            <br><small class="text-muted">{{ $item->notes }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-info">{{ $item->menu->category->name }}</span></td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($order->notes)
                    <div class="alert alert-secondary">
                        <strong>Catatan:</strong> {{ $order->notes }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-calculator me-2"></i>Ringkasan Pembayaran
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pajak (10%):</span>
                    <strong>Rp {{ number_format($order->tax, 0, ',', '.') }}</strong>
                </div>
                @if($order->discount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon:</span>
                        <strong class="text-danger">-Rp {{ number_format($order->discount, 0, ',', '.') }}</strong>
                    </div>
                @endif
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <h5>Total:</h5>
                    <h5 class="text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h5>
                </div>

                @if($order->payment)
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>Lunas</strong><br>
                        <small>{{ $order->payment->payment_number }}</small><br>
                        <small>{{ ucfirst($order->payment->payment_method) }}</small><br>
                        <small>{{ $order->payment->paid_at->format('d/m/Y H:i') }}</small>
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle me-2"></i>
                        <strong>Belum Dibayar</strong>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informasi Meja
            </div>
            <div class="card-body">
                <h5>Meja {{ $order->table->table_number }}</h5>
                <p class="mb-1">
                    <i class="bi bi-people me-1"></i>Kapasitas: {{ $order->table->capacity }} orang
                </p>
                <p class="mb-0">
                    Status:
                    @if($order->table->status === 'available')
                        <span class="badge bg-success">Tersedia</span>
                    @elseif($order->table->status === 'occupied')
                        <span class="badge bg-danger">Terisi</span>
                    @else
                        <span class="badge bg-warning text-dark">Direservasi</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
