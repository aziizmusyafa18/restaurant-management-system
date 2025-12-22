@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-credit-card me-2"></i>Konfirmasi Pembayaran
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

                <div class="alert alert-warning">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Metode Pembayaran yang Dipilih Customer:</strong>
                    @if($order->payment_method === 'cash')
                        💵 Tunai (Cash)
                    @elseif($order->payment_method === 'card')
                        💳 Kartu Debit/Kredit
                    @elseif($order->payment_method === 'e-wallet')
                        📱 E-Wallet (OVO, GoPay, Dana, dll)
                    @elseif($order->payment_method === 'bank_transfer')
                        🏦 Transfer Bank
                    @endif
                </div>

                <form action="{{ route('admin.payments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="payment_method" value="{{ $order->payment_method }}">
                    <input type="hidden" name="amount" id="hiddenAmount" value="{{ $order->total }}">
                    <input type="hidden" name="paid_amount" id="hiddenPaidAmount" value="0">
                    <input type="hidden" name="change_amount" id="hiddenChangeAmount" value="0">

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
                                <h4>Total Bayar:</h4>
                                <h4 class="text-primary" id="totalAmount">Rp {{ number_format($order->total, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Kalkulator Pembayaran -->
                    <div class="card border-success mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Perhitungan Kasir</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="paid_amount" class="form-label fw-bold">Uang Dibayar <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-success text-white">Rp</span>
                                        <input type="number" class="form-control form-control-lg"
                                               id="paid_amount"
                                               placeholder="Masukkan jumlah uang"
                                               min="0"
                                               step="1000"
                                               required
                                               oninput="calculateChange()">
                                    </div>
                                    <small class="text-muted">Masukkan nominal uang yang diterima dari customer</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Kembalian</label>
                                    <div class="alert alert-warning mb-0" style="font-size: 1.5rem; font-weight: bold;" id="changeDisplay">
                                        Rp 0
                                    </div>
                                    <small class="text-muted" id="changeStatus">Belum ada input pembayaran</small>
                                </div>
                            </div>

                            <!-- Shortcut Buttons untuk Uang Pas -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nominal Cepat:</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-outline-secondary" onclick="setQuickAmount({{ $order->total }})">
                                        Uang Pas
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="setQuickAmount(50000)">
                                        50.000
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="setQuickAmount(100000)">
                                        100.000
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="setQuickAmount(200000)">
                                        200.000
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" onclick="setQuickAmount(500000)">
                                        500.000
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="clearAmount()">
                                        <i class="bi bi-x-circle"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan Pembayaran</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                        <small class="text-muted">Opsional: Nomor referensi transaksi, catatan, dll</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled>
                            <i class="bi bi-check-lg me-1"></i>Konfirmasi Pembayaran
                        </button>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-lg me-1"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const totalAmount = {{ $order->total }};

function calculateChange() {
    const paidAmount = parseFloat(document.getElementById('paid_amount').value) || 0;
    const change = paidAmount - totalAmount;
    const changeDisplay = document.getElementById('changeDisplay');
    const changeStatus = document.getElementById('changeStatus');
    const submitBtn = document.getElementById('submitBtn');

    // Update hidden fields
    document.getElementById('hiddenPaidAmount').value = paidAmount;
    document.getElementById('hiddenChangeAmount').value = Math.max(0, change);

    if (paidAmount === 0) {
        changeDisplay.textContent = 'Rp 0';
        changeDisplay.className = 'alert alert-warning mb-0';
        changeStatus.textContent = 'Belum ada input pembayaran';
        changeStatus.className = 'text-muted';
        submitBtn.disabled = true;
    } else if (paidAmount < totalAmount) {
        changeDisplay.textContent = 'Rp ' + formatNumber(Math.abs(change));
        changeDisplay.className = 'alert alert-danger mb-0';
        changeStatus.textContent = 'Uang kurang! Masih kurang: Rp ' + formatNumber(Math.abs(change));
        changeStatus.className = 'text-danger fw-bold';
        submitBtn.disabled = true;
    } else if (paidAmount === totalAmount) {
        changeDisplay.textContent = 'Uang Pas ✓';
        changeDisplay.className = 'alert alert-success mb-0';
        changeStatus.textContent = 'Pembayaran pas, tidak ada kembalian';
        changeStatus.className = 'text-success fw-bold';
        submitBtn.disabled = false;
    } else {
        changeDisplay.textContent = 'Rp ' + formatNumber(change);
        changeDisplay.className = 'alert alert-info mb-0';
        changeStatus.textContent = 'Kembalian untuk customer';
        changeStatus.className = 'text-info fw-bold';
        submitBtn.disabled = false;
    }
}

function setQuickAmount(amount) {
    document.getElementById('paid_amount').value = amount;
    calculateChange();
}

function clearAmount() {
    document.getElementById('paid_amount').value = '';
    calculateChange();
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Auto focus to paid amount input
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('paid_amount').focus();
});
</script>
@endsection
