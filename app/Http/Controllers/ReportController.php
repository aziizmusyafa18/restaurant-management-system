<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Show report page with filters
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Export orders report to PDF
     */
    public function exportOrdersPDF(Request $request)
    {
        $query = Order::with(['table', 'orderItems.menu', 'payment']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        $data = [
            'orders' => $orders,
            'start_date' => $request->start_date ?? null,
            'end_date' => $request->end_date ?? null,
            'total_orders' => $orders->count(),
            'total_amount' => $orders->sum('total'),
        ];

        $pdf = Pdf::loadView('reports.orders-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'laporan-pesanan-' . Carbon::now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export payments report to PDF
     */
    public function exportPaymentsPDF(Request $request)
    {
        $query = Payment::with(['order.table']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('paid_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('paid_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest('paid_at')->get();

        $data = [
            'payments' => $payments,
            'start_date' => $request->start_date ?? null,
            'end_date' => $request->end_date ?? null,
            'total_payments' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
        ];

        $pdf = Pdf::loadView('reports.payments-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        $filename = 'laporan-pembayaran-' . Carbon::now()->format('Y-m-d-His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export orders report to CSV
     */
    public function exportOrdersCSV(Request $request)
    {
        $query = Order::with(['table', 'payment']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        $filename = 'laporan-pesanan-' . Carbon::now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'No. Pesanan',
                'Tanggal',
                'Meja',
                'Pelanggan',
                'Status',
                'Subtotal',
                'Pajak',
                'Diskon',
                'Total',
                'Status Pembayaran',
                'Metode Pembayaran'
            ]);

            // Data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->table->table_number,
                    $order->customer_name ?? '-',
                    ucfirst($order->status),
                    $order->subtotal,
                    $order->tax,
                    $order->discount,
                    $order->total,
                    $order->payment ? 'Lunas' : 'Belum Dibayar',
                    $order->payment ? ucfirst(str_replace('_', ' ', $order->payment->payment_method)) : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export payments report to CSV
     */
    public function exportPaymentsCSV(Request $request)
    {
        $query = Payment::with(['order.table']);

        // Apply filters
        if ($request->filled('start_date')) {
            $query->whereDate('paid_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('paid_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->latest('paid_at')->get();

        $filename = 'laporan-pembayaran-' . Carbon::now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header
            fputcsv($file, [
                'No. Pembayaran',
                'No. Pesanan',
                'Tanggal Bayar',
                'Meja',
                'Metode Pembayaran',
                'Jumlah',
                'Status'
            ]);

            // Data
            foreach ($payments as $payment) {
                fputcsv($file, [
                    $payment->payment_number,
                    $payment->order->order_number,
                    $payment->paid_at->format('d/m/Y H:i'),
                    $payment->order->table->table_number,
                    ucfirst(str_replace('_', ' ', $payment->payment_method)),
                    $payment->amount,
                    ucfirst($payment->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
