@extends('layouts.admin')

@section('judul', 'Tambah Stok')

@section('konten')

    <div class="konten-header">
        <h1>Input Stok Masuk</h1>
        <div class="subjudul">Tambah stok fisik etalase untuk roti <strong>{{ $produk->nama }}</strong>.</div>
    </div>

    <div class="kartu" style="max-width: 520px;">

        @if ($notifikasiId)
            <!-- Keterangan jika dipicu dari notifikasi otomatis -->
            <div style="background: var(--warning-bg); border-left: 3px solid var(--warning); padding: 10px 14px; border-radius: 4px; margin-bottom: 18px; font-size: 13px; color: var(--text);">
                Proses restock dari notifikasi peringatan stok menipis.
            </div>
        @endif

        <!-- Kotak Ringkasan Kapasitas -->
        <div class="row g-2 mb-4">
            <div class="col-4">
                <div class="kotak-ringkas text-center">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Stok Saat Ini</div>
                    <div class="angka mt-1" style="font-size: 18px; color: {{ $produk->stok_cache <= $produk->stok_minimum ? 'var(--danger)' : 'var(--text)' }};">
                        {{ $produk->stok_cache }}
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="kotak-ringkas text-center">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Kapasitas Rak</div>
                    <div class="angka mt-1" style="font-size: 18px; color: var(--text);">
                        {{ $produk->kapasitas_etalase }}
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="kotak-ringkas text-center">
                    <div style="font-size: 11px; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Maksimal Tambah</div>
                    <div class="angka mt-1" style="font-size: 18px; color: var(--accent);">
                        {{ max($produk->kapasitas_etalase - $produk->stok_cache, 0) }}
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.stok.tambah.store', $produk->id) }}">
            @csrf

            @if ($notifikasiId)
                <input type="hidden" name="notifikasi_id" value="{{ $notifikasiId }}">
            @endif

            <div class="mb-3">
                <label for="jumlah" class="form-label">
                    Jumlah Roti yang Ditambahkan <span style="color: var(--danger);">*</span>
                </label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    class="form-control"
                    min="1"
                    value="{{ old('jumlah') }}"
                    placeholder="Contoh: 15"
                    required
                    autofocus
                >
                <div class="form-text">
                    Jumlah ini akan dicatat ke dalam buku mutasi stok sebagai penerimaan roti baru hari ini.
                </div>
                @error('jumlah')
                    <div class="pesan-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn-roti">
                    Simpan Stok
                </button>
                <a href="{{ route('admin.stok.index') }}" class="btn-roti-outline">
                    Batal
                </a>
            </div>
        </form>
    </div>

@endsection