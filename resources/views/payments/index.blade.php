@extends('layouts.app')

@section('title', 'Riwayat Pembayaran')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-credit-card me-2"></i>Riwayat Pembayaran
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="120">No. Pembayaran</th>
                            <th>No. Order</th>
                            <th>Meja</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td><strong>{{ $payment->payment_number }}</strong></td>
                                <td>{{ $payment->order->order_number }}</td>
                                <td><span class="badge bg-info">Meja {{ $payment->order->table->table_number }}</span></td>
                                <td>
                                    @if($payment->payment_method === 'cash')
                                        <i class="bi bi-cash"></i> Tunai
                                    @elseif($payment->payment_method === 'card')
                                        <i class="bi bi-credit-card"></i> Kartu
                                    @elseif($payment->payment_method === 'e-wallet')
                                        <i class="bi bi-wallet2"></i> E-Wallet
                                    @else
                                        <i class="bi bi-bank"></i> Transfer
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($payment->status === 'completed')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($payment->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($payment->status === 'failed')
                                        <span class="badge bg-danger">Gagal</span>
                                    @else
                                        <span class="badge bg-secondary">Refund</span>
                                    @endif
                                </td>
                                <td>{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.orders.show', $payment->order) }}" class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th colspan="4" class="text-end">Total Pendapatan:</th>
                            <th colspan="4">
                                <strong class="text-success">
                                    Rp {{ number_format($payments->where('status', 'completed')->sum('amount'), 0, ',', '.') }}
                                </strong>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-credit-card display-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Pembayaran</h5>
                <p class="text-muted">Riwayat pembayaran akan muncul di sini</p>
            </div>
        @endif
    </div>
</div>
@endsection
