@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-receipt me-2"></i>Daftar Pesanan
            <span class="badge bg-success ms-2" id="realtimeIndicator">
                <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Real-time Active
            </span>
        </span>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Buat Pesanan Baru
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">No. Order</th>
                            <th>Meja</th>
                            <th>Pelanggan</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Metode</th>
                            <th>Pembayaran</th>
                            <th>Tanggal</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>
                                    <span class="badge bg-info">
                                        <i class="bi bi-grid-3x3"></i> Meja {{ $order->table->table_number }}
                                    </span>
                                </td>
                                <td>{{ $order->customer_name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $order->orderItems->count() }} item
                                    </span>
                                </td>
                                <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($order->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-info">Diproses</span>
                                    @elseif($order->status === 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->payment_method === 'cash')
                                        <span class="badge bg-secondary">💵 Cash</span>
                                    @elseif($order->payment_method === 'card')
                                        <span class="badge bg-primary">💳 Card</span>
                                    @elseif($order->payment_method === 'e-wallet')
                                        <span class="badge bg-info">📱 E-Wallet</span>
                                    @elseif($order->payment_method === 'bank_transfer')
                                        <span class="badge bg-success">🏦 Transfer</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->payment)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Lunas
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle"></i> Belum Bayar
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!$order->payment && $order->status !== 'cancelled')
                                            <a href="{{ route('admin.payments.create', ['order' => $order->id]) }}" class="btn btn-outline-success" title="Bayar">
                                                <i class="bi bi-credit-card"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-receipt display-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Pesanan</h5>
                <p class="text-muted">Mulai dengan membuat pesanan pertama</p>
                <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Buat Pesanan Baru
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Audio notification for new orders -->
<audio id="notificationSound" preload="auto">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTcIGWi77eefTRAMUKfj8LZjHAY4ktfzzHgrBSR3x/DdkEAKFF606+uoVRQKRp/g8r5sIQUrgezy2Yk3CBlou+3nn00QDFCn4/C2YxwGOJLX88x4KwUkd8fw3ZBBChRet+jrqFYUCkaf4PK+bSEFK4Hs8tmJNwgZaLvt559NEAxQp+PwtmMcBjiS1/PMeCsFJHfH8N2QQAoUXrfo66hWFApGn+DyvmwhBSuB7PLZiTcIGWi77eefTRAMUKfj8LZjHAY4ktfzzHkrBSR3x/DdkEAKFF636Ove3GVJDkF0=" type="audio/wav">
</audio>

@push('scripts')
<script>
let lastOrderId = {{ $orders->first()->id ?? 0 }};
let isPageVisible = true;

// Detect page visibility
document.addEventListener('visibilitychange', function() {
    isPageVisible = !document.hidden;
});

// Function to play notification sound
function playNotificationSound() {
    const audio = document.getElementById('notificationSound');
    audio.play().catch(e => console.log('Audio play failed:', e));
}

// Function to show browser notification
function showBrowserNotification(order) {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('Pesanan Baru Masuk! 🔔', {
            body: `Order: ${order.order_number}\nMeja: ${order.table.table_number}\nCustomer: ${order.customer_name || 'Guest'}`,
            icon: '/favicon.ico',
            tag: `order-${order.id}`,
            requireInteraction: true
        });
    }
}

// Request notification permission on page load
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// Function to fetch and update orders
function fetchOrders() {
    fetch('{{ route("admin.orders.index") }}?ajax=1&last_id=' + lastOrderId, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.newOrders && data.newOrders.length > 0) {
            // Play sound for new orders
            playNotificationSound();

            // Show browser notification
            data.newOrders.forEach(order => {
                showBrowserNotification(order);
            });

            // Update last order ID
            lastOrderId = data.newOrders[0].id;

            // Reload page to show new orders
            location.reload();
        }

        // Update indicator
        document.getElementById('realtimeIndicator').classList.remove('bg-danger');
        document.getElementById('realtimeIndicator').classList.add('bg-success');
    })
    .catch(error => {
        console.error('Error fetching orders:', error);
        document.getElementById('realtimeIndicator').classList.remove('bg-success');
        document.getElementById('realtimeIndicator').classList.add('bg-danger');
    });
}

// Poll every 5 seconds
setInterval(fetchOrders, 5000);

// Initial fetch after 5 seconds
setTimeout(fetchOrders, 5000);
</script>
@endpush
@endsection
