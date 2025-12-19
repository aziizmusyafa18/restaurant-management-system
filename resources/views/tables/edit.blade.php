@extends('layouts.app')

@section('title', 'Edit Meja')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-pencil me-2"></i>Edit Meja: {{ $table->table_number }}
    </div>
    <div class="card-body">
        <form action="{{ route('admin.tables.update', $table) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="table_number" class="form-label">Nomor Meja <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('table_number') is-invalid @enderror"
                               id="table_number" name="table_number"
                               value="{{ old('table_number', $table->table_number) }}"
                               placeholder="Contoh: 1, A1, VIP-01" required>
                        @error('table_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Nomor meja harus unik</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('capacity') is-invalid @enderror"
                                   id="capacity" name="capacity"
                                   value="{{ old('capacity', $table->capacity) }}"
                                   min="1" max="20" required>
                            <span class="input-group-text">orang</span>
                        </div>
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status Meja <span class="text-danger">*</span></label>
                <select class="form-select @error('status') is-invalid @enderror"
                        id="status" name="status" required>
                    <option value="available" {{ old('status', $table->status) === 'available' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="occupied" {{ old('status', $table->status) === 'occupied' ? 'selected' : '' }}>
                        Terisi
                    </option>
                    <option value="reserved" {{ old('status', $table->status) === 'reserved' ? 'selected' : '' }}>
                        Direservasi
                    </option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Perhatian:</strong> Pastikan tidak ada pesanan aktif pada meja ini sebelum mengubah statusnya.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Update Meja
                </button>
                <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
