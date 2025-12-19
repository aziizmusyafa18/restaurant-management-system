@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-egg-fried me-2"></i>Daftar Menu</span>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Menu
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($menus->count() > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($menus as $menu)
                    <div class="col">
                        <div class="card h-100">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image display-4"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $menu->name }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($menu->description, 80) }}</p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-info">{{ $menu->category->name }}</span>
                                    @if($menu->is_available)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-secondary">Habis</span>
                                    @endif
                                </div>
                                <h4 class="text-primary">Rp {{ number_format($menu->price, 0, ',', '.') }}</h4>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline w-50" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-egg-fried display-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Menu</h5>
                <p class="text-muted">Mulai dengan menambahkan menu pertama Anda</p>
                <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Menu
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
