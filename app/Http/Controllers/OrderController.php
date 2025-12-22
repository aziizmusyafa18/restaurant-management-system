<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['table', 'orderItems.menu', 'payment'])
            ->latest()
            ->get();

        // Handle AJAX request for real-time updates
        if ($request->ajax() || $request->get('ajax')) {
            $lastId = $request->get('last_id', 0);

            $newOrders = Order::with(['table', 'orderItems.menu', 'payment'])
                ->where('id', '>', $lastId)
                ->latest()
                ->get();

            return response()->json([
                'newOrders' => $newOrders,
                'count' => $newOrders->count()
            ]);
        }

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        $menus = Menu::with('category')->where('is_available', true)->get();
        return view('orders.create', compact('tables', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'customer_name' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'table_id' => $validated['table_id'],
                'customer_name' => $validated['customer_name'] ?? null,
                'discount' => $validated['discount'] ?? 0,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            foreach ($validated['items'] as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $order->calculateTotal();

            Table::findOrFail($validated['table_id'])->update(['status' => 'occupied']);

            DB::commit();

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load(['table', 'orderItems.menu.category', 'payment']);
        return view('orders.show', compact('order'));
    }

    public function print(Order $order)
    {
        $order->load(['table', 'orderItems.menu.category', 'payment']);
        return view('orders.print', compact('order'));
    }

    public function edit(Order $order)
    {
        $tables = Table::all();
        $menus = Menu::with('category')->where('is_available', true)->get();
        $order->load(['orderItems.menu']);
        return view('orders.edit', compact('order', 'tables', 'menus'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update($validated);

        if ($validated['status'] === 'completed' || $validated['status'] === 'cancelled') {
            $order->table->update(['status' => 'available']);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy(Order $order)
    {
        $order->table->update(['status' => 'available']);
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}
