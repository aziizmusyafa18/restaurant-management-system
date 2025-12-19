@extends('layouts.app')

@section('title', 'Buat Pesanan Baru')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-plus-lg me-2"></i>Buat Pesanan Baru
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="table_id" class="form-label">Pilih Meja <span class="text-danger">*</span></label>
                        <select class="form-select @error('table_id') is-invalid @enderror"
                                id="table_id" name="table_id" required>
                            <option value="">-- Pilih Meja --</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                    Meja {{ $table->table_number }} (Kapasitas: {{ $table->capacity }} orang)
                                </option>
                            @endforeach
                        </select>
                        @error('table_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror"
                               id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
                               placeholder="Opsional">
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Pilih Menu</h5>

            <div class="row mb-3">
                @foreach($menus->groupBy('category.name') as $categoryName => $categoryMenus)
                    <div class="col-12 mb-3">
                        <h6 class="text-muted">{{ $categoryName }}</h6>
                        <div class="row">
                            @foreach($categoryMenus as $menu)
                                <div class="col-md-3 mb-2">
                                    <div class="card menu-item" data-menu-id="{{ $menu->id }}" data-menu-name="{{ $menu->name }}" data-menu-price="{{ $menu->price }}" style="cursor: pointer;">
                                        <div class="card-body p-2">
                                            @if($menu->image)
                                                <img src="{{ asset('storage/' . $menu->image) }}" class="img-fluid mb-2 rounded" style="height: 80px; object-fit: cover; width: 100%;">
                                            @endif
                                            <h6 class="mb-1">{{ $menu->name }}</h6>
                                            <p class="text-primary mb-0"><strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong></p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <hr>

            <h5 class="mb-3">Pesanan</h5>
            <div id="orderItems" class="mb-3">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>Klik menu di atas untuk menambahkan ke pesanan
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="discount" class="form-label">Diskon (Rp)</label>
                        <input type="number" class="form-control" id="discount" name="discount" value="0" min="0" step="1000">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card bg-light mb-3">
                <div class="card-body">
                    <h5>Ringkasan Pesanan</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong id="subtotal">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak (10%):</span>
                        <strong id="tax">Rp 0</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon:</span>
                        <strong id="discountDisplay">Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total:</h5>
                        <h5 class="text-primary" id="total">Rp 0</h5>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                    <i class="bi bi-check-lg me-1"></i>Buat Pesanan
                </button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
let orderItems = [];
let itemIndex = 0;

document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', function() {
        const menuId = this.dataset.menuId;
        const menuName = this.dataset.menuName;
        const menuPrice = parseFloat(this.dataset.menuPrice);

        addOrderItem(menuId, menuName, menuPrice);
    });
});

document.getElementById('discount').addEventListener('input', calculateTotal);

function addOrderItem(menuId, menuName, menuPrice) {
    const existingItem = orderItems.find(item => item.menuId === menuId);

    if (existingItem) {
        existingItem.quantity++;
        updateItemDisplay(existingItem.index, existingItem.quantity);
    } else {
        orderItems.push({
            index: itemIndex,
            menuId: menuId,
            menuName: menuName,
            menuPrice: menuPrice,
            quantity: 1
        });

        addItemToDOM(itemIndex, menuId, menuName, menuPrice, 1);
        itemIndex++;
    }

    calculateTotal();
}

function addItemToDOM(index, menuId, menuName, menuPrice, quantity) {
    const orderItemsDiv = document.getElementById('orderItems');
    const alertInfo = orderItemsDiv.querySelector('.alert-info');
    if (alertInfo) alertInfo.remove();

    const itemHtml = `
        <div class="card mb-2" id="item-${index}">
            <div class="card-body p-2">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <strong>${menuName}</strong><br>
                        <small class="text-muted">Rp ${menuPrice.toLocaleString('id-ID')}</small>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group input-group-sm">
                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity(${index})">-</button>
                            <input type="number" class="form-control text-center" id="qty-${index}" value="${quantity}" min="1" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity(${index})">+</button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <strong id="subtotal-${index}">Rp ${(menuPrice * quantity).toLocaleString('id-ID')}</strong>
                    </div>
                    <div class="col-md-2 text-end">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                <input type="hidden" name="items[${index}][menu_id]" value="${menuId}">
                <input type="hidden" name="items[${index}][quantity]" id="input-qty-${index}" value="${quantity}">
            </div>
        </div>
    `;

    orderItemsDiv.insertAdjacentHTML('beforeend', itemHtml);
}

function increaseQuantity(index) {
    const item = orderItems.find(i => i.index === index);
    if (item) {
        item.quantity++;
        updateItemDisplay(index, item.quantity);
        calculateTotal();
    }
}

function decreaseQuantity(index) {
    const item = orderItems.find(i => i.index === index);
    if (item && item.quantity > 1) {
        item.quantity--;
        updateItemDisplay(index, item.quantity);
        calculateTotal();
    }
}

function updateItemDisplay(index, quantity) {
    const item = orderItems.find(i => i.index === index);
    document.getElementById(`qty-${index}`).value = quantity;
    document.getElementById(`input-qty-${index}`).value = quantity;
    document.getElementById(`subtotal-${index}`).textContent = `Rp ${(item.menuPrice * quantity).toLocaleString('id-ID')}`;
}

function removeItem(index) {
    orderItems = orderItems.filter(item => item.index !== index);
    document.getElementById(`item-${index}`).remove();

    if (orderItems.length === 0) {
        document.getElementById('orderItems').innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Klik menu di atas untuk menambahkan ke pesanan</div>';
    }

    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    orderItems.forEach(item => {
        subtotal += item.menuPrice * item.quantity;
    });

    const tax = subtotal * 0.10;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const total = subtotal + tax - discount;

    document.getElementById('subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
    document.getElementById('tax').textContent = `Rp ${tax.toLocaleString('id-ID')}`;
    document.getElementById('discountDisplay').textContent = `Rp ${discount.toLocaleString('id-ID')}`;
    document.getElementById('total').textContent = `Rp ${total.toLocaleString('id-ID')}`;

    document.getElementById('submitBtn').disabled = orderItems.length === 0;
}
</script>
@endsection
