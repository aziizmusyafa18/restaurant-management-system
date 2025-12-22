@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-pencil me-2"></i>Edit User
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                <select class="form-select @error('role') is-invalid @enderror"
                        id="role" name="role" required onchange="updateEmailHint()">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" id="emailHint">
                    @if($user->role === 'admin')
                        <i class="bi bi-info-circle"></i> Email harus menggunakan domain <strong>@adminresto.com</strong>
                    @elseif($user->role === 'kasir')
                        <i class="bi bi-info-circle"></i> Email harus menggunakan domain <strong>@cashierman.com</strong>
                    @endif
                </small>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" minlength="6">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter.</small>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation" minlength="6">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Update User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function updateEmailHint() {
    const role = document.getElementById('role').value;
    const emailHint = document.getElementById('emailHint');

    if (role === 'admin') {
        emailHint.innerHTML = '<i class="bi bi-info-circle"></i> Email harus menggunakan domain <strong>@adminresto.com</strong>';
        emailHint.classList.remove('text-muted');
        emailHint.classList.add('text-danger');
    } else if (role === 'kasir') {
        emailHint.innerHTML = '<i class="bi bi-info-circle"></i> Email harus menggunakan domain <strong>@cashierman.com</strong>';
        emailHint.classList.remove('text-muted');
        emailHint.classList.add('text-primary');
    } else {
        emailHint.innerHTML = '<i class="bi bi-info-circle"></i> Silakan pilih role terlebih dahulu';
        emailHint.classList.remove('text-danger', 'text-primary');
        emailHint.classList.add('text-muted');
    }
}
</script>
@endsection
