@extends('layouts.admin')

@section('judul', 'Pengaturan Toko')

@section('konten')

    <div class="konten-header">
        <h1>Pengaturan Toko</h1>
        <div class="subjudul">Kelola identitas toko, tarif ongkir COD, serta kontak WhatsApp resmi yang tersinkronisasi otomatis ke seluruh sistem.</div>
    </div>

    @if (session('sukses'))
        <div class="kartu mb-4" style="padding: 12px 16px; border-left: 4px solid var(--success);">
            <div style="color: var(--success); font-weight: 600;">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('sukses') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="kartu mb-4" style="padding: 12px 16px; border-left: 4px solid var(--danger); background: var(--danger-bg);">
            <div style="color: var(--danger); font-weight: 600;">
                Mohon periksa kembali isian formulir di bawah ini.
            </div>
        </div>
    @endif

    <div class="kartu" style="max-width: 720px;">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}">
            @csrf
            @method('PUT')

            <!-- Bagian 1: Identitas Toko -->
            <div class="mb-4">
                <h3 style="font-size: 15px; font-weight: 700; color: var(--accent-dark); border-bottom: 1px solid var(--border); padding-bottom: 8px; margin-bottom: 16px;">
                    <i class="bi bi-shop me-1 text-warning"></i> Identitas Toko
                </h3>

                <div class="mb-3">
                    <label for="nama_toko" class="form-label">Nama Toko / Brand <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        id="nama_toko"
                        name="nama_toko"
                        value="{{ old('nama_toko', $toko['nama']) }}"
                        class="form-control"
                        placeholder="Contoh: Roti Dalili"
                        required
                    >
                    <div class="form-text">Tampil pada halaman Pelanggan, Kasir, Admin, dan header Struk PDF.</div>
                    @error('nama_toko') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat_toko" class="form-label">Alamat Lengkap Gerai <span class="text-danger">*</span></label>
                    <textarea
                        id="alamat_toko"
                        name="alamat_toko"
                        rows="3"
                        class="form-control"
                        placeholder="Contoh: Jl. H. Montong No.9 9, Ciganjur, Jagakarsa, Jakarta Selatan"
                        required
                    >{{ old('alamat_toko', $toko['alamat']) }}</textarea>
                    <div class="form-text">Ditampilkan di Halaman Kontak, peta Google Maps, dan lokasi pengambilan toko saat Checkout.</div>
                    @error('alamat_toko') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Bagian 2: Kontak WhatsApp Bisnis -->
            <div class="mb-4">
                <h3 style="font-size: 15px; font-weight: 700; color: var(--accent-dark); border-bottom: 1px solid var(--border); padding-bottom: 8px; margin-bottom: 16px;">
                    <i class="bi bi-whatsapp me-1 text-success"></i> Kontak WhatsApp Bisnis
                </h3>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="no_wa_kasir" class="form-label">Nomor WA Kasir (Layanan Pesanan) <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="no_wa_kasir"
                            name="no_wa_kasir"
                            value="{{ old('no_wa_kasir', $toko['no_wa_kasir']) }}"
                            class="form-control angka"
                            placeholder="6281234567890"
                            required
                        >
                        <div class="form-text">Dipakai untuk tombol "Chat WhatsApp Kasir" & formulir Kontak. Boleh ketik awalan <code>08</code> atau <code>628</code>.</div>
                        @error('no_wa_kasir') <div class="pesan-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_wa_admin" class="form-label">Nomor WA Admin (Refund & Keluhan) <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="no_wa_admin"
                            name="no_wa_admin"
                            value="{{ old('no_wa_admin', $toko['no_wa_admin']) }}"
                            class="form-control angka"
                            placeholder="6281234567890"
                            required
                        >
                        <div class="form-text">Dipakai pada tombol konfirmasi pengembalian dana (refund) pesanan online yang dibatalkan.</div>
                        @error('no_wa_admin') <div class="pesan-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Tarif Pengiriman -->
            <div class="mb-4">
                <h3 style="font-size: 15px; font-weight: 700; color: var(--accent-dark); border-bottom: 1px solid var(--border); padding-bottom: 8px; margin-bottom: 16px;">
                    <i class="bi bi-truck me-1 text-primary"></i> Pengiriman Online (COD)
                </h3>

                <div class="mb-3" style="max-width: 320px;">
                    <label for="ongkir_flat" class="form-label">Tarif Ongkir Flat Kurir Toko (Rp) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        id="ongkir_flat"
                        name="ongkir_flat"
                        value="{{ old('ongkir_flat', $toko['ongkir_flat']) }}"
                        class="form-control angka"
                        min="0"
                        step="500"
                        required
                    >
                    <div class="form-text">Berlaku untuk pesanan baru yang memilih pengantaran kurir toko (tidak memengaruhi omzet murni roti).</div>
                    @error('ongkir_flat') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn-roti" style="padding: 9px 20px; font-weight: 700;">
                    <i class="bi bi-check-lg me-1"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

@endsection
