<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.table')
            ->latest()
            ->get();
        return view('payments.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $orderId = $request->query('order');
        $order = Order::with(['table', 'orderItems.menu'])->findOrFail($orderId);

        return view('payments.create', compact('order'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'payment_method' => 'required|in:cash,card,e-wallet,bank_transfer',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'change_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Validate order not already paid
        if ($order->payment) {
            return back()->with('error', 'Pesanan ini sudah dibayar!');
        }

        // Validate paid amount
        if ($validated['paid_amount'] < $validated['amount']) {
            return back()->with('error', 'Jumlah pembayaran kurang dari total yang harus dibayar!')->withInput();
        }

        $payment = Payment::create([
            'order_id' => $validated['order_id'],
            'payment_method' => $validated['payment_method'],
            'amount' => $validated['amount'],
            'paid_amount' => $validated['paid_amount'],
            'change_amount' => $validated['change_amount'],
            'status' => 'completed',
            'paid_at' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        $order->update(['status' => 'completed']);
        $order->table->update(['status' => 'available']);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function show(Payment $payment)
    {
        $payment->load('order.table', 'order.orderItems.menu');
        return view('payments.show', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil dihapus!');
    }
}
