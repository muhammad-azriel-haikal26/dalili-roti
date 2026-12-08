@extends('layouts.admin')

@section('judul', 'Tutup Toko')

@section('konten')

    <!-- Header Halaman -->
    <div class="konten-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>Tutup Toko Harian</h1>
            <div class="subjudul">
                Operasional Tanggal: <strong>{{ today()->translatedFormat('l, d F Y') }}</strong>
            </div>
        </div>
        <div>
            <a href="{{ route('admin.tutup-toko.show') }}" class="btn-roti-outline" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 13.5px; padding: 8px 16px; background: var(--surface);">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat & Detail Waste Roti</span>
            </a>
        </div>
    </div>

    <!-- Alert Error Umum -->
    @error('umum')
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--danger); background: var(--danger-bg); margin-bottom: 20px;">
            <div style="color: var(--danger); font-weight: 600;">
                {{ $message }}
            </div>
        </div>
    @enderror

   
    <!-- toko belum dibuka -->
    @if ($belumBuka)
        <div class="kartu" style="max-width: 640px; border-left: 4px solid var(--accent); background: #FFFDF9;">
            <div class="kartu-header">
                <h3 style="color: var(--accent-dark);">Operasional Toko Belum Dibuka</h3>
            </div>
            <p style="margin-bottom: 12px; color: var(--text);">
                Toko hari ini belum dibuka operasionalnya oleh Admin. Anda tidak dapat melakukan tutup toko sebelum operasional toko dibuka.
            </p>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.dashboard') }}" class="btn-roti">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

    
    <!-- toko hari ini sudah tutup -->
    @elseif ($sudahTutup)
        <div class="kartu" style="max-width: 640px; border-left: 4px solid var(--success);">
            <div class="kartu-header">
                <h3 style="color: var(--success);">Toko Hari Ini Sudah Ditutup</h3>
            </div>
            <p style="margin-bottom: 12px; color: var(--text);">
                Operasional toko hari ini telah resmi ditutup pada pukul <strong>{{ $sudahTutup->waktu->format('H:i') }}</strong> oleh <strong>{{ $sudahTutup->dilakukanOleh->nama }}</strong>.
            </p>
            <div class="p-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px;">
                <div style="font-size: 13px; color: var(--text-muted);">Total Roti Sisa (Waste) Tercatat:</div>
                <div class="angka mt-1" style="font-size: 22px; font-weight: 700; color: var(--text);">
                    {{ $sudahTutup->total_waste }} <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">buah roti</span>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('admin.tutup-toko.show', ['tanggal' => $sudahTutup->tanggal_operasional->format('Y-m-d')]) }}" class="btn-roti shadow-sm" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                    <i class="bi bi-eye-fill"></i>
                    <span>Lihat Detail Roti Sisa (Waste)</span>
                </a>
            </div>
            <div class="form-text mt-3">
                Semua stok etalase sudah di-reset ke 0. Penambahan stok baru dapat dilakukan besok pagi pada menu <strong>Kelola Stok</strong>.
            </div>
        </div>

    
    <!-- masih ada shift -->
    @elseif ($adaShiftBerlangsung)
        <div class="kartu" style="max-width: 640px; border-left: 4px solid var(--warning); background: var(--warning-bg);">
            <div class="kartu-header">
                <h3 style="color: var(--warning);">Tidak Dapat Menutup Toko</h3>
            </div>
            <p style="margin-bottom: 8px; color: var(--text);">
                Masih ada shift kasir yang berstatus <strong>berlangsung</strong> pada hari ini.
            </p>
            <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 16px;">
                Toko hanya boleh ditutup jika semua kasir telah menyelesaikan transaksinya dan melakukan <strong>Tutup Shift</strong>.
            </div>
            <a href="{{ route('admin.laporan.index') }}" class="btn-roti-outline" style="background: var(--surface);">
                Periksa Status Shift Kasir
            </a>
        </div>

    <!-- siap proses tutup toko -->
    @else
        <div class="kartu" style="max-width: 680px;">
            <div class="kartu-header">
                <h3>Pencatatan Sisa Roti Etalase (Waste)</h3>
            </div>

            <div class="p-3 mb-4" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 13px; color: var(--text);">
                Hitung sisa fisik roti yang tidak terjual di rak/etalase malam ini. Sisa ini akan dibukukan sebagai <strong>waste</strong>, selisih hitungan sistem akan dicatat sebagai koreksi, dan stok seluruh etalase akan di-reset menjadi <strong>0</strong> untuk persiapan produksi esok hari.
            </div>

            <form method="POST" action="{{ route('admin.tutup-toko.store') }}">
                @csrf

                <div style="overflow-x: auto; margin-bottom: 20px;">
                    <table class="tabel-admin">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th style="width: 130px;">Stok Sistem</th>
                                <th style="width: 150px;">Sisa Fisik Nyata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produks as $produk)
                                <tr>
                                    <td style="font-weight: 600;">
                                        {{ $produk->nama }}
                                    </td>
                                    <td>
                                        <span class="angka" style="font-size: 14px; color: var(--text-muted);">
                                            {{ $produk->stok_cache }}
                                        </span>
                                    </td>
                                    <td>
                                        <input
                                            type="number"
                                            name="sisa[{{ $produk->id }}]"
                                            value="{{ max(0, $produk->stok_cache) }}"
                                            min="0"
                                            class="form-control angka"
                                            style="padding: 5px 10px; font-size: 13.5px; width: 100px;"
                                            required
                                        >
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                    <button
                        type="submit"
                        class="btn-roti"
                        style="background: var(--danger); border-color: var(--danger);"
                        onclick="return confirm('Apakah Anda yakin ingin menutup toko hari ini? Seluruh stok etalase akan direset ke 0.')"
                    >
                        Tutup Toko & Catat Waste
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn-roti-outline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    @endif

@endsection