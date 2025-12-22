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
        $unavailableItems = [];

        foreach ($cart as $id => $item) {
            $menu = Menu::find($id);
            if ($menu) {
                // Check if menu is still available
                if (!$menu->is_available) {
                    $unavailableItems[] = $menu->name;
                    continue;
                }

                $cartItems[] = [
                    'menu' => $menu,
                    'quantity' => $item['quantity'],
                    'notes' => $item['notes'] ?? '',
                    'subtotal' => $menu->price * $item['quantity']
                ];
                $subtotal += $menu->price * $item['quantity'];
            }
        }

        // If there are unavailable items, notify user
        if (!empty($unavailableItems)) {
            $message = 'Beberapa menu tidak tersedia: ' . implode(', ', $unavailableItems);
            session()->flash('warning', $message);
        }

        // If cart is empty after filtering unavailable items
        if (empty($cartItems)) {
            return redirect()->route('customer.home')->with('error', 'Semua menu di keranjang tidak tersedia!');
        }

        $tax = $subtotal * 0.10;
        $total = $subtotal + $tax;

        return view('customer.checkout', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'payment_method' => 'required|in:cash,card,e-wallet,bank_transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.home')->with('error', 'Keranjang Anda kosong!');
        }

        // Find or create table with the given table number
        $table = Table::where('table_number', $validated['table_number'])->first();

        if (!$table) {
            // Create new table if not exists
            $table = Table::create([
                'table_number' => $validated['table_number'],
                'capacity' => 4, // default capacity
                'status' => 'occupied',
            ]);
        } else {
            // Check if table is already occupied
            if ($table->status === 'occupied') {
                return back()->with('error', 'Maaf, meja nomor ' . $validated['table_number'] . ' sedang digunakan. Silakan pilih meja lain atau hubungi staff.')->withInput();
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'table_id' => $table->id,
                'customer_name' => $validated['customer_name'],
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            $hasValidItems = false;

            foreach ($cart as $id => $item) {
                $menu = Menu::find($id);

                // Skip if menu not found or not available
                if (!$menu || !$menu->is_available) {
                    continue;
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'notes' => $item['notes'] ?? null,
                ]);

                $hasValidItems = true;
            }

            // If no valid items, rollback
            if (!$hasValidItems) {
                DB::rollBack();
                return back()->with('error', 'Tidak ada menu yang tersedia dari keranjang Anda. Silakan pesan ulang.');
            }

            $order->calculateTotal();

            // Update table status to occupied (if not already)
            if ($table->status !== 'occupied') {
                $table->update(['status' => 'occupied']);
            }

            Session::forget('cart');

            DB::commit();

            return redirect()->route('customer.order.success', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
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
