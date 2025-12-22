<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Receipt - {{ $order->order_number }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            padding: 20px;
            max-width: 80mm;
            margin: 0 auto;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .receipt-header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .receipt-header p {
            font-size: 11px;
            margin: 2px 0;
        }

        .receipt-info {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #000;
        }

        .receipt-info table {
            width: 100%;
            font-size: 11px;
        }

        .receipt-info td {
            padding: 2px 0;
        }

        .receipt-info td:first-child {
            width: 40%;
        }

        .receipt-items {
            margin-bottom: 15px;
        }

        .receipt-items table {
            width: 100%;
            font-size: 11px;
        }

        .receipt-items th {
            text-align: left;
            padding: 5px 0;
            border-bottom: 1px solid #000;
        }

        .receipt-items td {
            padding: 5px 0;
        }

        .item-name {
            width: 50%;
        }

        .item-qty {
            width: 15%;
            text-align: center;
        }

        .item-price {
            width: 20%;
            text-align: right;
        }

        .item-total {
            width: 25%;
            text-align: right;
        }

        .item-notes {
            font-size: 10px;
            font-style: italic;
            color: #666;
            padding-left: 10px;
        }

        .receipt-total {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }

        .receipt-total table {
            width: 100%;
            font-size: 11px;
        }

        .receipt-total td {
            padding: 3px 0;
        }

        .receipt-total td:last-child {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            font-size: 13px;
            border-top: 2px solid #000;
            padding-top: 5px !important;
        }

        .receipt-payment {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #000;
        }

        .receipt-payment table {
            width: 100%;
            font-size: 11px;
        }

        .receipt-payment td {
            padding: 2px 0;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 11px;
        }

        .receipt-footer p {
            margin: 5px 0;
        }

        @media print {
            body {
                padding: 0;
            }

            .no-print {
                display: none;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button:hover {
            background: #1a252f;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">
        🖨️ Print
    </button>

    <div class="receipt">
        <!-- Header -->
        <div class="receipt-header">
            <h1>PT. RODHENA</h1>
            <p>PP HM AL MAHRUSIYAH III</p>
            <p>Telp: +62 812-3456-7890</p>
            <p>Email: info@rodhena.com</p>
        </div>

        <!-- Order Info -->
        <div class="receipt-info">
            <table>
                <tr>
                    <td>No. Pesanan</td>
                    <td>: {{ $order->order_number }}</td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: {{ $order->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Meja</td>
                    <td>: {{ $order->table->table_number }}</td>
                </tr>
                @if($order->customer_name)
                <tr>
                    <td>Pelanggan</td>
                    <td>: {{ $order->customer_name }}</td>
                </tr>
                @endif
                <tr>
                    <td>Kasir</td>
                    <td>: {{ auth()->user()->name ?? 'System' }}</td>
                </tr>
            </table>
        </div>

        <!-- Items -->
        <div class="receipt-items">
            <table>
                <thead>
                    <tr>
                        <th class="item-name">Item</th>
                        <th class="item-qty">Qty</th>
                        <th class="item-price">Harga</th>
                        <th class="item-total">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td class="item-name">{{ $item->menu->name }}</td>
                        <td class="item-qty">{{ $item->quantity }}</td>
                        <td class="item-price">{{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="item-total">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if($item->notes)
                    <tr>
                        <td colspan="4" class="item-notes">* {{ $item->notes }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total -->
        <div class="receipt-total">
            <table>
                <tr>
                    <td>Subtotal</td>
                    <td>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Pajak (10%)</td>
                    <td>Rp {{ number_format($order->tax, 0, ',', '.') }}</td>
                </tr>
                @if($order->discount > 0)
                <tr>
                    <td>Diskon</td>
                    <td>Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>TOTAL</td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <!-- Payment Info -->
        @if($order->payment)
        <div class="receipt-payment">
            <table>
                <tr>
                    <td><strong>PEMBAYARAN</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td>No. Pembayaran</td>
                    <td>: {{ $order->payment->payment_number }}</td>
                </tr>
                <tr>
                    <td>Metode</td>
                    <td>: {{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}</td>
                </tr>
                <tr>
                    <td>Total Tagihan</td>
                    <td>: Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</td>
                </tr>
                @if($order->payment->paid_amount > 0)
                <tr>
                    <td>Uang Dibayar</td>
                    <td>: Rp {{ number_format($order->payment->paid_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Kembalian</td>
                    <td>: Rp {{ number_format($order->payment->change_amount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td>Status</td>
                    <td>: LUNAS</td>
                </tr>
                <tr>
                    <td>Tanggal Bayar</td>
                    <td>: {{ $order->payment->paid_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
        @else
        <div class="receipt-payment">
            <table>
                <tr>
                    <td><strong>STATUS PEMBAYARAN</strong></td>
                    <td><strong>: BELUM DIBAYAR</strong></td>
                </tr>
            </table>
        </div>
        @endif

        <!-- Footer -->
        <div class="receipt-footer">
            <p><strong>Terima Kasih Atas Kunjungan Anda!</strong></p>
            <p>Selamat Menikmati Hidangan Anda</p>
            <p>================================</p>
            <p style="font-size: 9px;">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
