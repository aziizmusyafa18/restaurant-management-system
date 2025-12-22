@extends('customer.layout')

@section('title', 'Checkout')

@section('content')
<div class="row">
    <div class="col-lg-12 mb-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h5>
            </div>
            <div class="card-body">
                @if(!empty($cartItems))
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    <tr id="cart-item-{{ $item['menu']->id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item['menu']->image)
                                                    <img src="{{ asset('storage/' . $item['menu']->image) }}"
                                                         class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $item['menu']->name }}</strong><br>
                                                    <small class="text-muted">{{ $item['menu']->category->name }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="input-group input-group-sm" style="width: 120px; margin: 0 auto;">
                                                <button class="btn btn-outline-secondary" type="button"
                                                        onclick="updateQuantity({{ $item['menu']->id }}, -1)">-</button>
                                                <input type="text" class="form-control text-center"
                                                       id="qty-{{ $item['menu']->id }}"
                                                       value="{{ $item['quantity'] }}" readonly>
                                                <button class="btn btn-outline-secondary" type="button"
                                                        onclick="updateQuantity({{ $item['menu']->id }}, 1)">+</button>
                                            </div>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($item['menu']->price, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            <strong id="subtotal-{{ $item['menu']->id }}">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </strong>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="removeFromCart({{ $item['menu']->id }})">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <h6>Informasi Tambahan</h6>
                        <form action="{{ route('customer.order.store') }}" method="POST" id="checkoutForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="customer_name" class="form-label">Nama Anda <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('customer_name') is-invalid @enderror"
                                           id="customer_name" name="customer_name" required>
                                    @error('customer_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="table_number" class="form-label">Nomor Meja <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('table_number') is-invalid @enderror"
                                           id="table_number" name="table_number"
                                           placeholder="Contoh: 1, 2, 3..."
                                           min="1" required>
                                    @error('table_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Silakan masukkan nomor meja yang tertera di meja Anda
                                    </small>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                    <select class="form-select @error('payment_method') is-invalid @enderror"
                                            id="payment_method" name="payment_method" required>
                                        <option value="">-- Pilih Metode Pembayaran --</option>
                                        <option value="cash">💵 Tunai (Cash)</option>
                                        <option value="card">💳 Kartu Debit/Kredit</option>
                                        <option value="e-wallet">📱 E-Wallet (OVO, GoPay, Dana, dll)</option>
                                        <option value="bank_transfer">🏦 Transfer Bank</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2"
                                              placeholder="Tambahkan catatan untuk pesanan Anda (opsional)"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-cart-x display-1 text-muted"></i>
                        <h4 class="mt-3">Keranjang Anda Kosong</h4>
                        <p class="text-muted">Silakan tambahkan menu terlebih dahulu</p>
                        <a href="{{ route('customer.home') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Menu
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($cartItems))
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 rounded-3 sticky-top" style="top: 90px;">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Ringkasan Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <strong id="displaySubtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pajak (10%)</span>
                    <strong id="displayTax">Rp {{ number_format($tax, 0, ',', '.') }}</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <h5>Total</h5>
                    <h5 class="text-primary" id="displayTotal">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                </div>

                <button type="submit" form="checkoutForm" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-check-lg me-2"></i>Konfirmasi Pesanan
                </button>

                <a href="{{ route('customer.home') }}" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left me-2"></i>Tambah Menu Lagi
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
let cartData = @json($cartItems ?? []);

function updateQuantity(menuId, change) {
    const qtyInput = document.getElementById(`qty-${menuId}`);
    let currentQty = parseInt(qtyInput.value);
    let newQty = currentQty + change;

    if (newQty < 1) return;

    fetch(`/customer/cart/${menuId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ quantity: newQty })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            qtyInput.value = newQty;
            location.reload(); // Reload untuk update harga
        }
    });
}

function removeFromCart(menuId) {
    if (!confirm('Hapus menu ini dari keranjang?')) return;

    fetch(`/customer/cart/${menuId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}
</script>
@endpush
