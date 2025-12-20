@extends('customer.layout')

@section('title', 'Menu Restoran')

@section('content')
<div class="container py-5">

<!-- Alerts -->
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

<!-- Page Header -->
<div class="page-header text-center mb-5">
    <h1 class="page-title">Menu Kami</h1>
    <p class="page-subtitle">Temukan berbagai pilihan menu lezat dengan kualitas terbaik</p>
</div>

<!-- Search Bar -->
<div class="row mb-5">
    <div class="col-md-10 col-lg-8 mx-auto">
        <form action="{{ route('customer.menu') }}" method="GET">
            <div class="search-container">
                <div class="input-group input-group-lg">
                    <span class="input-group-text search-icon">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control search-input" name="search" placeholder="Cari menu favorit Anda..." value="{{ request('search') }}">
                    <button class="btn btn-search" type="submit">
                        <i class="bi bi-arrow-right-circle-fill me-2"></i>Cari Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .page-header {
        background: rgba(255, 255, 255, 0.95);
        padding: 2rem;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        animation: fadeInDown 0.6s ease-out;
    }

    .page-title {
        font-size: 3rem;
        font-weight: 800;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .page-subtitle {
        font-size: 1.2rem;
        color: #6c757d;
        margin: 0;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .search-container {
        background: rgba(255, 255, 255, 0.95);
        padding: 0.5rem;
        border-radius: 50px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }

    .search-icon {
        background: transparent;
        border: none;
        color: var(--primary-color);
        font-size: 1.3rem;
        padding-left: 1.5rem;
    }

    .search-input {
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 1rem;
    }

    .btn-search {
        border-radius: 50px;
        padding: 0.8rem 2rem;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
    }

    .btn-search:hover {
        transform: translateX(5px);
        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .display-3 {
            font-size: 2rem;
        }

        .lead {
            font-size: 1rem;
        }

        .hero-badge {
            font-size: 0.75rem;
            padding: 0.5rem 1rem;
        }

        .search-container {
            border-radius: 20px;
            padding: 0.3rem;
        }

        .search-icon {
            padding-left: 1rem;
            font-size: 1.1rem;
        }

        .btn-search {
            padding: 0.6rem 1.2rem;
            font-size: 0.85rem;
        }

        .btn-search i {
            display: none;
        }

        .category-filter {
            padding: 1.5rem;
        }

        .category-filter h5 {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .hero-content {
            padding: 1rem 0.5rem;
        }

        .display-3 {
            font-size: 1.5rem;
        }

        .hero-badge {
            font-size: 0.65rem;
            padding: 0.4rem 0.8rem;
        }

        .gap-2 {
            gap: 0.25rem !important;
        }

        .search-input {
            font-size: 0.9rem;
        }

        .custom-toast {
            min-width: 280px;
        }

        .toast-icon {
            font-size: 1.5rem !important;
        }
    }
</style>

<!-- Category Filter -->
@if($categories->count() > 0)
<div class="category-filter">
    <h5 class="mb-3"><i class="bi bi-grid me-2"></i>Kategori Menu</h5>
    <div class="d-flex flex-wrap">
        <a href="{{ route('customer.menu') }}" class="btn category-btn {{ !request('category') ? 'active' : '' }}">
            <i class="bi bi-grid-3x3"></i> Semua
        </a>
        @foreach($categories as $category)
            <a href="{{ route('customer.menu', ['category' => $category->id]) }}"
               class="btn category-btn {{ request('category') == $category->id ? 'active' : '' }}">
                {{ $category->name }} ({{ $category->menus_count }})
            </a>
        @endforeach
    </div>
</div>
@endif

<!-- Menu Grid -->
@if($menus->count() > 0)
    <div class="row g-4">
        @foreach($menus as $menu)
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card menu-card">
                    <div class="position-relative">
                        @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}">
                        @else
                            <div class="bg-gradient d-flex align-items-center justify-content-center" style="height: 220px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-image text-white display-1 opacity-75"></i>
                            </div>
                        @endif
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-info bg-opacity-90 px-3 py-2" style="backdrop-filter: blur(5px);">
                                <i class="bi bi-tag-fill me-1"></i>{{ $menu->category->name }}
                            </span>
                        </div>
                        <div class="position-absolute top-0 end-0 m-3">
                            @if($menu->is_available)
                                <span class="badge bg-success bg-opacity-90 px-3 py-2" style="backdrop-filter: blur(5px);">
                                    <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-90 px-3 py-2" style="backdrop-filter: blur(5px);">
                                    <i class="bi bi-x-circle-fill me-1"></i>Habis
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-2">{{ $menu->name }}</h5>
                        <p class="card-text text-muted small mb-3" style="min-height: 40px;">
                            {{ Str::limit($menu->description, 65) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="menu-price">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Harga</small>
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                            <div class="text-end">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-half text-warning"></i>
                            </div>
                        </div>
                        @if($menu->is_available)
                            <button class="btn btn-add-cart" onclick="addToCart({{ $menu->id }}, '{{ $menu->name }}')">
                                <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                            </button>
                        @else
                            <button class="btn btn-secondary w-100 py-3" disabled style="border-radius: 15px; opacity: 0.6;">
                                <i class="bi bi-x-circle me-2"></i>Tidak Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <div class="mb-4" style="background: rgba(255, 255, 255, 0.9); padding: 3rem; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <i class="bi bi-inbox display-1 text-muted mb-3"></i>
            <h4 class="mt-3 mb-2" style="color: var(--dark-color);">Menu Tidak Ditemukan</h4>
            <p class="text-muted">Coba cari dengan kata kunci lain atau pilih kategori berbeda</p>
        </div>
    </div>
@endif

<!-- Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="cartToast" class="toast custom-toast border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-body p-4">
            <div class="d-flex align-items-center">
                <div class="toast-icon me-3">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold">Berhasil!</h6>
                    <p class="mb-0 small" id="toastMessage">Menu berhasil ditambahkan ke keranjang!</p>
                </div>
                <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-toast {
        background: linear-gradient(135deg, var(--success-color) 0%, #40c057 100%);
        color: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(81, 207, 102, 0.4);
        min-width: 320px;
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .custom-toast .toast-icon {
        font-size: 2rem;
        animation: scaleIn 0.5s ease-out 0.2s backwards;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
        }
        to {
            transform: scale(1);
        }
    }

    .custom-toast.hide {
        animation: slideOutRight 0.5s ease-out;
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 2rem;
        }

        .page-subtitle {
            font-size: 1rem;
        }
    }
</style>

</div>
@endsection

@push('scripts')
<script>
function addToCart(menuId, menuName) {
    fetch('{{ route('customer.cart.add') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            menu_id: menuId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count
            updateCartCount();

            // Show toast notification
            document.getElementById('toastMessage').textContent = menuName + ' ditambahkan ke keranjang!';
            const toast = new bootstrap.Toast(document.getElementById('cartToast'));
            toast.show();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menambahkan menu ke keranjang');
    });
}
</script>
@endpush
