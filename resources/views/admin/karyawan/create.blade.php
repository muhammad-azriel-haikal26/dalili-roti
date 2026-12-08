@extends('layouts.admin')

@section('judul', 'Tambah Karyawan')

@section('konten')

    <div class="konten-header">
        <h1>Tambah Karyawan Baru</h1>
        <div class="subjudul">Buat akun untuk kasir toko atau administrator sistem.</div>
    </div>

    <div class="kartu" style="max-width: 540px;">
        <form method="POST" action="{{ route('admin.karyawan.store') }}">
            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span style="color: var(--danger);">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Contoh: Siti Aisyah" required autofocus>
                @error('nama') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Username Login <span style="color: var(--danger);">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" placeholder="Contoh: kasir1" required>
                <div class="form-text">Digunakan saat karyawan login ke sistem.</div>
                @error('username') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi (Password) <span style="color: var(--danger);">*</span></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                @error('password') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Role -->
            <div class="mb-4">
                <label for="role" class="form-label">Peran Akses (Role) <span style="color: var(--danger);">*</span></label>
                <select id="role" name="role" class="form-select" required>
                    <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir (Akses Transaksi & Shift)</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh Kelola Toko)</option>
                </select>
                @error('role') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn-roti">
                    Simpan Karyawan
                </button>
                <a href="{{ route('admin.karyawan.index') }}" class="btn-roti-outline">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection