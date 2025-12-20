<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pesanan</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2c3e50;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #2c3e50;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }

        .header p {
            margin: 3px 0;
            font-size: 9px;
            color: #999;
        }

        .info {
            margin-bottom: 15px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 3px 0;
            font-size: 9px;
        }

        .info td:first-child {
            width: 30%;
            font-weight: bold;
        }

        .summary {
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .summary table {
            width: 100%;
        }

        .summary td {
            padding: 5px;
            font-size: 11px;
        }

        .summary td:last-child {
            text-align: right;
            font-weight: bold;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table thead {
            background: #2c3e50;
            color: white;
        }

        .data-table th {
            padding: 8px 5px;
            font-size: 9px;
            text-align: left;
            font-weight: bold;
        }

        .data-table td {
            padding: 6px 5px;
            font-size: 9px;
            border-bottom: 1px solid #ddd;
        }

        .data-table tbody tr:hover {
            background: #f8f9fa;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-warning {
            background: #ffc107;
            color: #000;
        }

        .badge-info {
            background: #17a2b8;
            color: white;
        }

        .badge-success {
            background: #28a745;
            color: white;
        }

        .badge-danger {
            background: #dc3545;
            color: white;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }

        .total-row {
            font-weight: bold;
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>RESTOAPP</h1>
        <h2>LAPORAN PESANAN</h2>
        <p>Jl. Kuliner No. 123, Jakarta Selatan | Telp: +62 812-3456-7890</p>
    </div>

    <!-- Report Info -->
    <div class="info">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ now()->format('d F Y, H:i') }}</td>
            </tr>
            @if($start_date && $end_date)
            <tr>
                <td>Periode</td>
                <td>: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</td>
            </tr>
            @elseif($start_date)
            <tr>
                <td>Dari Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }}</td>
            </tr>
            @elseif($end_date)
            <tr>
                <td>Sampai Tanggal</td>
                <td>: {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</td>
            </tr>
            @endif
            <tr>
                <td>Total Pesanan</td>
                <td>: {{ $total_orders }} pesanan</td>
            </tr>
            <tr>
                <td>Total Pendapatan</td>
                <td>: Rp {{ number_format($total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">No. Pesanan</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 8%;">Meja</th>
                <th style="width: 15%;">Pelanggan</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 15%;" class="text-right">Total</th>
                <th style="width: 10%;">Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $index => $order)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="text-center">{{ $order->table->table_number }}</td>
                <td>{{ $order->customer_name ?? '-' }}</td>
                <td class="text-center">
                    @if($order->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @elseif($order->status === 'processing')
                        <span class="badge badge-info">Diproses</span>
                    @elseif($order->status === 'completed')
                        <span class="badge badge-success">Selesai</span>
                    @else
                        <span class="badge badge-danger">Dibatalkan</span>
                    @endif
                </td>
                <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($order->payment)
                        <span class="badge badge-success">Lunas</span>
                    @else
                        <span class="badge badge-warning">Pending</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data pesanan</td>
            </tr>
            @endforelse

            @if($orders->count() > 0)
            <tr class="total-row">
                <td colspan="6" class="text-right">TOTAL KESELURUHAN:</td>
                <td class="text-right">Rp {{ number_format($total_amount, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            @endif
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem RestoApp pada {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
