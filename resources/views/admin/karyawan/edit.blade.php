@extends('layouts.admin')

@section('judul', 'Edit Karyawan')

@section('konten')

    <div class="konten-header">
        <h1>Edit Karyawan</h1>
        <div class="subjudul">Perbarui akun pegawai: <strong>{{ $karyawan->nama }}</strong></div>
    </div>

    <div class="kartu" style="max-width: 540px;">
        <form method="POST" action="{{ route('admin.karyawan.update', $karyawan->id) }}">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap <span style="color: var(--danger);">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $karyawan->nama) }}" class="form-control" required autofocus>
                @error('nama') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label for="username" class="form-label">Username Login <span style="color: var(--danger);">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username', $karyawan->username) }}" class="form-control" required>
                @error('username') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Password Baru -->
            <div class="mb-3">
                <label for="password" class="form-label">Ganti Kata Sandi (Password)</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password baru">
                <div class="form-text">Biarkan kolom ini kosong jika tidak ingin mengganti password karyawan.</div>
                @error('password') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Role -->
            <div class="mb-4">
                <label for="role" class="form-label">Peran Akses (Role) <span style="color: var(--danger);">*</span></label>
                <select id="role" name="role" class="form-select" required>
                    <option value="kasir" {{ old('role', $karyawan->role) === 'kasir' ? 'selected' : '' }}>Kasir (Akses Transaksi & Shift)</option>
                    <option value="admin" {{ old('role', $karyawan->role) === 'admin' ? 'selected' : '' }}>Admin (Akses Penuh Kelola Toko)</option>
                </select>
                @error('role') <div class="pesan-error">{{ $message }}</div> @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn-roti">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.karyawan.index') }}" class="btn-roti-outline">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection