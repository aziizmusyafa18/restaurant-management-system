@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Laporan & Export Data</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Generate dan export laporan pesanan serta pembayaran dalam format PDF atau CSV/Excel</p>

                <div class="row g-4 mt-3">
                    <!-- Laporan Pesanan -->
                    <div class="col-md-6">
                        <div class="card border-primary h-100">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Laporan Pesanan</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.reports.orders.pdf') }}" method="GET" id="ordersForm">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Mulai</label>
                                        <input type="date" class="form-control" name="start_date" value="{{ date('Y-m-01') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Selesai</label>
                                        <input type="date" class="form-control" name="end_date" value="{{ date('Y-m-d') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Status Pesanan</label>
                                        <select class="form-select" name="status">
                                            <option value="">Semua Status</option>
                                            <option value="pending">Pending</option>
                                            <option value="processing">Diproses</option>
                                            <option value="completed">Selesai</option>
                                            <option value="cancelled">Dibatalkan</option>
                                        </select>
                                    </div>

                                    <hr>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-danger btn-lg">
                                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="exportOrdersCSV()">
                                            <i class="bi bi-file-earmark-excel me-2"></i>Export CSV/Excel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Pembayaran -->
                    <div class="col-md-6">
                        <div class="card border-success h-100">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="bi bi-credit-card me-2"></i>Laporan Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.reports.payments.pdf') }}" method="GET" id="paymentsForm">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Mulai</label>
                                        <input type="date" class="form-control" name="start_date" value="{{ date('Y-m-01') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Selesai</label>
                                        <input type="date" class="form-control" name="end_date" value="{{ date('Y-m-d') }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Metode Pembayaran</label>
                                        <select class="form-select" name="payment_method">
                                            <option value="">Semua Metode</option>
                                            <option value="cash">Cash</option>
                                            <option value="card">Kartu Debit/Kredit</option>
                                            <option value="e-wallet">E-Wallet</option>
                                            <option value="bank_transfer">Transfer Bank</option>
                                        </select>
                                    </div>

                                    <hr>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-danger btn-lg">
                                            <i class="bi bi-file-pdf me-2"></i>Export PDF
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="exportPaymentsCSV()">
                                            <i class="bi bi-file-earmark-excel me-2"></i>Export CSV/Excel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Informasi</h6>
                            <ul class="mb-0">
                                <li><strong>PDF:</strong> Format laporan lengkap dengan header, footer, dan styling profesional</li>
                                <li><strong>CSV/Excel:</strong> Format data mentah yang dapat diolah lebih lanjut di Microsoft Excel atau Google Sheets</li>
                                <li><strong>Filter:</strong> Gunakan filter tanggal dan status untuk menyaring data sesuai kebutuhan</li>
                                <li><strong>Period Default:</strong> Secara default menampilkan data bulan berjalan</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportOrdersCSV() {
    const form = document.getElementById('ordersForm');
    const originalAction = form.action;
    form.action = '{{ route('admin.reports.orders.csv') }}';
    form.submit();
    form.action = originalAction;
}

function exportPaymentsCSV() {
    const form = document.getElementById('paymentsForm');
    const originalAction = form.action;
    form.action = '{{ route('admin.reports.payments.csv') }}';
    form.submit();
    form.action = originalAction;
}
</script>
@endsection
