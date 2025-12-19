@extends('layouts.app')

@section('title', 'Daftar Meja')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-grid-3x3 me-2"></i>Daftar Meja</span>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Meja
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($tables->count() > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                @foreach($tables as $table)
                    <div class="col">
                        <div class="card h-100 border-2
                            @if($table->status === 'available') border-success
                            @elseif($table->status === 'occupied') border-danger
                            @else border-warning
                            @endif">
                            <div class="card-body text-center">
                                <div class="display-4 mb-3">
                                    @if($table->status === 'available')
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    @elseif($table->status === 'occupied')
                                        <i class="bi bi-x-circle-fill text-danger"></i>
                                    @else
                                        <i class="bi bi-clock-fill text-warning"></i>
                                    @endif
                                </div>

                                <h4 class="card-title">Meja {{ $table->table_number }}</h4>

                                <p class="mb-2">
                                    <i class="bi bi-people-fill me-1"></i>
                                    Kapasitas: <strong>{{ $table->capacity }} orang</strong>
                                </p>

                                <div class="mb-3">
                                    @if($table->status === 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($table->status === 'occupied')
                                        <span class="badge bg-danger">Terisi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Direservasi</span>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="btn-group btn-group-sm w-100">
                                    <a href="{{ route('admin.tables.edit', $table) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="d-inline w-50" onsubmit="return confirm('Yakin ingin menghapus meja ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title">Ringkasan Status Meja</h6>
                            <div class="row text-center">
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <i class="bi bi-check-circle-fill text-success display-6"></i>
                                        <h4 class="mt-2">{{ $tables->where('status', 'available')->count() }}</h4>
                                        <p class="text-muted mb-0">Tersedia</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <i class="bi bi-x-circle-fill text-danger display-6"></i>
                                        <h4 class="mt-2">{{ $tables->where('status', 'occupied')->count() }}</h4>
                                        <p class="text-muted mb-0">Terisi</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3">
                                        <i class="bi bi-clock-fill text-warning display-6"></i>
                                        <h4 class="mt-2">{{ $tables->where('status', 'reserved')->count() }}</h4>
                                        <p class="text-muted mb-0">Direservasi</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-grid-3x3 display-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Meja</h5>
                <p class="text-muted">Mulai dengan menambahkan meja pertama Anda</p>
                <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Meja
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
