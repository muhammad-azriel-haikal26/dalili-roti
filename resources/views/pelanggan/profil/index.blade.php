@extends('layouts.pelanggan')

@section('judul', 'Profil Saya')

@section('konten')
<div class="container py-4" style="max-width: 800px;">

    <!-- HEADER PROFIL -->
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1" style="color: var(--text-main);">Profil & Akun Saya</h1>
        <p class="text-muted small mb-0">Kelola informasi pribadi, nomor kontak, alamat pengiriman, dan keamanan akun Anda.</p>
    </div>

    <!-- notifikasi sukses profile -->
    @if (session('sukses'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 p-3 d-flex align-items-center gap-2">
            <span class="fw-bold">&check;</span>
            <div>{{ session('sukses') }}</div>
        </div>
    @endif

    <!-- motifikasi sukses password -->
    @if (session('sukses_password'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 p-3 d-flex align-items-center gap-2">
            <span class="fw-bold">&check;</span>
            <div>{{ session('sukses_password') }}</div>
        </div>
    @endif

    <!-- rincian aktivitas akun -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <div class="row g-3 align-items-center">
            <div class="col-sm-6">
                <span class="text-muted small d-block">Akun Terdaftar</span>
                <div class="fw-bold fs-5 text-dark mt-1">{{ $pelanggan->nama }}</div>
                <div class="small text-muted font-monospace">{{ $pelanggan->email }}</div>
            </div>
            <div class="col-sm-6 border-start-sm pt-2 pt-sm-0">
                <div class="d-flex gap-4">
                    <div>
                        <span class="text-muted small d-block">Total Pesanan</span>
                        <span class="fw-bold fs-5 text-dark">{{ $totalPesanan }}</span>
                        <span class="small text-muted">transaksi</span>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Pesanan Aktif</span>
                        <span class="fw-bold fs-5" style="color: var(--primary);">{{ $pesananAktif }}</span>
                        @if ($pesananAktif > 0)
                            <a href="{{ route('pelanggan.pesanan.index') }}" class="small d-block fw-semibold" style="color: var(--primary); text-decoration: none;">
                                Pantau sekarang &rarr;
                            </a>
                        @else
                            <span class="small text-muted">saat ini</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- form edit profile -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <h5 class="fw-bold mb-3" style="color: var(--text-main);">Informasi Pribadi & Kontak</h5>
        <p class="text-muted small mb-4">Perbarui data diri dan alamat utama untuk memudahkan pengantaran pesanan roti Anda.</p>

        <form method="POST" action="{{ route('pelanggan.profil.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control rounded-3 @error('nama') is-invalid @enderror" value="{{ old('nama', $pelanggan->nama) }}" required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" id="email" class="form-control rounded-3 bg-light text-muted" value="{{ $pelanggan->email }}" disabled>
                    <div class="form-text">Email adalah tanda pengenal login utama dan tidak dapat diubah.</div>
                </div>
                <div class="col-md-6">
                    <label for="no_hp" class="form-label small fw-semibold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                    <input type="tel" id="no_hp" name="no_hp" class="form-control rounded-3 @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $pelanggan->no_hp) }}" placeholder="Contoh: 08123456789" required>
                    <div class="form-text">Digunakan kasir/kurir untuk konfirmasi pesanan online.</div>
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="alamat" class="form-label small fw-semibold">Alamat Pengiriman Utama (Default COD)</label>
                <textarea id="alamat" name="alamat" rows="3" class="form-control rounded-3 @error('alamat') is-invalid @enderror" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, atau patokan">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                <div class="form-text">Alamat ini akan otomatis terisi setiap kali Anda memesan roti dengan pengantaran COD.</div>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn-dalili rounded-pill px-4 py-2">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- form ganti pw -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <h5 class="fw-bold mb-3" style="color: var(--text-main);">Keamanan & Ganti Password</h5>
        <p class="text-muted small mb-4">Gunakan password yang kuat dengan minimal 6 karakter demi menjaga keamanan akun Anda.</p>

        <form method="POST" action="{{ route('pelanggan.profil.password') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label small fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                <input type="password" id="current_password" name="current_password" class="form-control rounded-3 @error('current_password') is-invalid @enderror" placeholder="Masukkan password lama Anda" required>
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label small fw-semibold">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password" class="form-control rounded-3 @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password baru" required>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
