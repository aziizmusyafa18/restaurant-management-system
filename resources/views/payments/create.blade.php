@extends('layouts.app')

@section('title', 'Proses Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-credit-card me-2"></i>Proses Pembayaran
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <h6 class="mb-2">Detail Pesanan</h6>
                    <p class="mb-1"><strong>No. Order:</strong> {{ $order->order_number }}</p>
                    <p class="mb-1"><strong>Meja:</strong> {{ $order->table->table_number }}</p>
                    @if($order->customer_name)
                        <p class="mb-1"><strong>Pelanggan:</strong> {{ $order->customer_name }}</p>
                    @endif
                    <p class="mb-0"><strong>Total Items:</strong> {{ $order->orderItems->count() }} item</p>
                </div>

                <form action="{{ route('admin.payments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select class="form-select @error('payment_method') is-invalid @enderror"
                                id="payment_method" name="payment_method" required>
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>
                                Tunai (Cash)
                            </option>
                            <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>
                                Kartu Debit/Kredit
                            </option>
                            <option value="e-wallet" {{ old('payment_method') === 'e-wallet' ? 'selected' : '' }}>
                                E-Wallet (OVO, GoPay, Dana, dll)
                            </option>
                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah Pembayaran <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control @error('amount') is-invalid @enderror"
                                   id="amount" name="amount" value="{{ old('amount', $order->total) }}"
                                   min="0" step="1000" required>
                        </div>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Total yang harus dibayar: Rp {{ number_format($order->total, 0, ',', '.') }}</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                        <small class="text-muted">Opsional: Nomor referensi transaksi, dll</small>
                    </div>

                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">Ringkasan Pembayaran</h5>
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
                            <div class="d-flex justify-content-between">
                                <h5>Total Bayar:</h5>
                                <h5 class="text-primary">Rp {{ number_format($order->total, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-1"></i>Proses Pembayaran
                        </button>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-1"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
