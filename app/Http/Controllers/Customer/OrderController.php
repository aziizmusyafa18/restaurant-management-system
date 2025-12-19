<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.home')->with('error', 'Keranjang Anda kosong!');
        }

        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $menu = Menu::find($id);
            if ($menu) {
                $cartItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? '',
                    'subtotal' => $menu->price * $item['quantity']
                ];
                $subtotal += $menu->price * $item['quantity'];
            }
        }

        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        $tables = Table::where('status', 'available')->get();

        return view('customer.checkout', compact('cartItems', 'subtotal', 'tax', 'total', 'tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.home')->with('error', 'Keranjang Anda kosong!');
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'table_id' => $validated['table_id'],
                'customer_name' => $validated['customer_name'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $item) {
                $menu = Menu::findOrFail($id);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $order->calculateTotal();

            Table::findOrFail($validated['table_id'])->update(['status' => 'occupied']);

            Session::forget('cart');

            DB::commit();

            return redirect()->route('customer.order.success', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function success(Order $order)
    {
        $order->load(['table', 'orderItems.menu']);
        return view('customer.success', compact('order'));
    }

    public function track($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['table', 'orderItems.menu', 'payment'])
            ->firstOrFail();

        return view('customer.track', compact('order'));
    }
}
