@extends('layouts.admin')

@section('judul', 'Dashboard')

@section('konten')

    <div class="konten-header">
        <h1>Dashboard</h1>
        <div class="subjudul">Ringkasan operasional dan kondisi stok hari ini.</div>
    </div>

    @if (session('sukses'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--success); margin-bottom: 20px;">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--danger); background: var(--danger-bg); margin-bottom: 20px;">
            <div style="color: var(--danger); font-weight: 600;">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- status toko -->
    @if ($statusTokoHariIni === 'belum_buka')
        <div class="kartu mb-4" style="background: #FFFDF9; border: 2px dashed var(--accent); border-radius: var(--radius); padding: 18px 22px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background:#d97706;"></span>
                        <h3 style="margin: 0; color: var(--accent-dark); font-size: 17px;">Operasional Toko Hari Ini Belum Dibuka</h3>
                    </div>
                    <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                        Kasir belum dapat membuka shift dan pemesanan online belum dibuka untuk pelanggan.
                        @if ($totalStokRoti == 0)
                            <span style="color: var(--danger); font-weight: 600;">(Perhatian: Total stok roti di rak saat ini masih 0 pcs. Disarankan mengisi stok terlebih dahulu).</span>
                        @else
                            <span>(Total stok roti siap jual saat ini: <strong>{{ $totalStokRoti }} pcs</strong>).</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.stok.index') }}" class="btn-roti-outline" style="font-size: 13px; padding: 7px 14px;">
                        Periksa Stok
                    </a>
                    <button type="button" class="btn-roti" data-bs-toggle="modal" data-bs-target="#modalBukaToko" style="font-size: 13px; padding: 7px 18px; font-weight: 700;">
                        <i class="bi bi-door-open-fill me-1"></i> Buka Toko Hari Ini
                    </button>
                </div>
            </div>
        </div>

        <!-- modal buka operasional toko hari ini -->
        <div class="modal fade" id="modalBukaToko" tabindex="-1" aria-labelledby="modalBukaTokoLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: var(--radius); border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.15);">
                    <div class="modal-header" style="background: var(--bg); border-bottom: 1px solid var(--border); padding: 16px 20px;">
                        <h5 class="modal-title d-flex align-items-center gap-2" id="modalBukaTokoLabel" style="font-size: 16px; font-weight: 700; color: var(--accent-dark); margin: 0;">
                            <i class="bi bi-door-open-fill text-warning"></i> Buka Operasional Toko Hari Ini
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.buka-toko.store') }}">
                        @csrf
                        <div class="modal-body" style="padding: 20px;">
                            <div class="alert alert-info py-2 px-3 d-flex align-items-center gap-2 mb-3" style="font-size: 13px; border-radius: 8px;">
                                <i class="bi bi-info-circle-fill fs-5 text-primary"></i>
                                <div>
                                    Dengan membuka toko, <strong>Kasir dapat membuka shift</strong> dan <strong>Pelanggan online dapat mulai berbelanja</strong>.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="catatanBukaToko" class="form-label fw-bold" style="font-size: 13px; color: var(--accent-dark);">
                                    Catatan / Pesan Operasional Hari Ini <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <textarea class="form-control" id="catatanBukaToko" name="catatan" rows="3" 
                                    placeholder="Contoh: semangat yaaa kerjanya / hari ini kita tutup sampai jam 10..." 
                                    style="font-size: 13px; border-radius: 8px; border: 1px solid var(--border);"></textarea>
                                <div class="form-text" style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">
                                    Catatan ini akan tampil di dashboard Admin & layar buka shift Kasir, serta tersimpan di database sebagai memo pembukaan toko.
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="background: var(--bg); border-top: 1px solid var(--border); padding: 12px 20px;">
                            <button type="button" class="btn-roti-outline" data-bs-dismiss="modal" style="font-size: 13px; padding: 6px 14px;">
                                Batal
                            </button>
                            <button type="submit" class="btn-roti" style="font-size: 13px; padding: 6px 18px; font-weight: 700;">
                                <i class="bi bi-check-circle-fill me-1"></i> Konfirmasi & Buka Toko
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @elseif ($statusTokoHariIni === 'buka')
        <div class="kartu mb-4" style="background: #FAF5EE; border-left: 5px solid var(--success); padding: 14px 18px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background: var(--success);"></span>
                    <span style="font-weight: 700; color: var(--accent-dark); font-size: 14px;">
                        Toko Sedang Buka (Operasional Aktif)
                    </span>
                    <span style="font-size: 12.5px; color: var(--text-muted);">
                        · Dibuka pukul {{ $infoBukaToko ? $infoBukaToko->waktu->format('H:i') : '-' }} WIB
                        @if($infoBukaToko && $infoBukaToko->dibukaOleh)
                            oleh <strong>{{ $infoBukaToko->dibukaOleh->nama }}</strong>
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.tutup-toko.form') }}" class="btn-roti-outline" style="font-size: 12px; padding: 4px 10px;">
                    Tutup Toko Nanti Malam &rarr;
                </a>
            </div>
            @if ($infoBukaToko && $infoBukaToko->catatan)
                <div class="mt-2 pt-2 border-top d-flex align-items-start gap-2" style="font-size: 12.5px; color: #854d0e;">
                    <i class="bi bi-pin-angle-fill text-warning mt-1"></i>
                    <div>
                        <strong>Catatan Operasional Hari Ini:</strong> <em>"{{ $infoBukaToko->catatan }}"</em>
                    </div>
                </div>
            @endif
        </div>
    @elseif ($statusTokoHariIni === 'tutup')
        <div class="kartu mb-4" style="background: #FAF5EE; border-left: 5px solid #6b7280; padding: 12px 18px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background: #6b7280;"></span>
                    <span style="font-weight: 700; color: #374151; font-size: 14px;">
                        Toko Sudah Ditutup untuk Hari Ini
                    </span>
                    <span style="font-size: 12.5px; color: var(--text-muted);">
                        · Ditutup pukul {{ $infoTutupToko ? $infoTutupToko->waktu->format('H:i') : '-' }} WIB
                        @if($infoTutupToko && $infoTutupToko->dilakukanOleh)
                            oleh <strong>{{ $infoTutupToko->dilakukanOleh->nama }}</strong>
                        @endif
                        (Total waste: {{ $infoTutupToko ? $infoTutupToko->total_waste : 0 }} roti)
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('admin.tutup-toko.show', ['tanggal' => today()->format('Y-m-d')]) }}" class="btn-roti-outline" style="font-size: 12px; padding: 4px 10px; background: #ffffff; text-decoration: none;">
                        <i class="bi bi-eye-fill me-1"></i> Rincian Waste Roti &rarr;
                    </a>
                    <span class="badge" style="background: #e5e7eb; color: #4b5563; font-size: 11px;">Operasional Selesai</span>
                </div>
            </div>
        </div>
    @endif

    <!-- tabel permintaan void harus di respon admin -->
    @if (!$permintaanVoid->isEmpty())
        <div class="kartu mb-4" style="background: var(--warning-bg); border-left: 5px solid var(--warning);">
            <div class="kartu-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-danger-indicator">!</span>
                    <h3 style="color: var(--accent-dark);">Permintaan Pembatalan (VOID) QRIS Perlu Konfirmasi</h3>
                </div>
                <span class="status status-menipis">{{ $permintaanVoid->count() }} Permintaan</span>
            </div>

            <div class="p-2 mb-3" style="font-size: 13px; color: var(--text);">
                Kasir mengajukan pembatalan transaksi QRIS berikut. Harap periksa mutasi rekening sebelum menyetujui.
            </div>

            <div style="overflow-x: auto;">
                <table class="tabel-admin" style="background: var(--surface); border-radius: 6px;">
                    <thead>
                        <tr>
                            <th>No. Struk</th>
                            <th>Kasir Pemohon</th>
                            <th>Total QRIS</th>
                            <th>Alasan Pengajuan</th>
                            <th style="text-align: right; width: 180px;">Tindakan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permintaanVoid as $pv)
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $pv->no_struk }}
                                    <div style="font-size: 11.5px; color: var(--text-muted); font-weight: normal;">
                                        {{ $pv->waktu->format('H:i') }}
                                    </div>
                                </td>
                                <td>{{ $pv->karyawan->nama }}</td>
                                <td class="angka" style="font-size: 14px; color: var(--accent-dark);">
                                    Rp {{ number_format($pv->total, 0, ',', '.') }}
                                </td>
                                <td style="font-size: 13px;">
                                    <em>"{{ $pv->alasan_pembatalan }}"</em>
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex gap-1">
                                        <!-- Form Setujui (ACC) -->
                                        <form method="POST" action="{{ route('admin.void.setujui', $pv->id) }}" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn-roti" style="padding: 4px 10px; font-size: 12px; background: var(--success); border-color: var(--success);" onclick="return confirm('Setujui pembatalan ini? Roti akan dikembalikan ke etalase.')">
                                                ACC
                                            </button>
                                        </form>

                                        <!-- Form Tolak -->
                                        <form method="POST" action="{{ route('admin.void.tolak', $pv->id) }}" style="margin: 0;">
                                            @csrf
                                            <input type="hidden" name="alasan_tolak" value="Ditolak oleh Admin">
                                            <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: var(--danger); color: var(--danger);" onclick="return confirm('Tolak permohonan pembatalan ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- tabel permintaan void online harus acc admin -->
    @if (!$permintaanVoidOnline->isEmpty())
        <div class="kartu mb-4" style="background: #fff7ed; border-left: 5px solid #ea580c;">
            <div class="kartu-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-danger-indicator" style="background: #ea580c;">!</span>
                    <h3 style="color: #9a3412;">Permintaan Pembatalan (VOID) Pesanan Online Perlu Konfirmasi</h3>
                </div>
                <span class="status status-menipis" style="background: #ffedd5; color: #9a3412;">{{ $permintaanVoidOnline->count() }} Permintaan</span>
            </div>

            <div class="p-2 mb-3" style="font-size: 13px; color: var(--text);">
                Kasir mengajukan pembatalan pesanan online QRIS berikut. Jika disetujui (ACC), stok roti otomatis kembali ke etalase dan Admin wajib memproses refund dana ke pelanggan.
            </div>

            <div style="overflow-x: auto;">
                <table class="tabel-admin" style="background: var(--surface); border-radius: 6px;">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total Bayar (Refund)</th>
                            <th>Pemohon & Alasan</th>
                            <th style="text-align: right; width: 180px;">Tindakan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permintaanVoidOnline as $pvo)
                            <tr>
                                <td style="font-weight: 600;">
                                    <a href="{{ route('admin.pemesanan.show', $pvo->id) }}" style="color: var(--accent); text-decoration: none;">
                                        {{ $pvo->kode_pesanan }}
                                    </a>
                                    <div style="font-size: 11.5px; color: var(--text-muted); font-weight: normal;">
                                        {{ $pvo->updated_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $pvo->pelanggan->nama ?? '-' }}</div>
                                    <small style="color: var(--text-muted); font-size: 11px;">{{ $pvo->pelanggan->no_hp ?? '-' }}</small>
                                </td>
                                <td class="angka" style="font-size: 14px; color: #ea580c; font-weight: 700;">
                                    Rp {{ number_format($pvo->total, 0, ',', '.') }}
                                </td>
                                <td style="font-size: 12.5px;">
                                    <div>Oleh: <strong>{{ str_starts_with($pvo->alasan_pembatalan ?? '', '[Diajukan Pembeli]') ? 'Pelanggan' : ($pvo->dibatalkanOleh->nama ?? 'Kasir') }}</strong></div>
                                    <em style="color: var(--text-muted);">"{{ $pvo->alasan_pembatalan }}"</em>
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex gap-1">
                                        <!-- Form Setujui (ACC) -->
                                        <form method="POST" action="{{ route('admin.void-online.setujui', $pvo->id) }}" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn-roti" style="padding: 4px 10px; font-size: 12px; background: var(--success); border-color: var(--success);" onclick="return confirm('Setujui pembatalan pesanan online ini? Roti akan dikembalikan ke etalase dan Anda harus me-refund dana pelanggan.')">
                                                ACC
                                            </button>
                                        </form>

                                        <!-- Form Tolak -->
                                        <form method="POST" action="{{ route('admin.void-online.tolak', $pvo->id) }}" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: var(--danger); color: var(--danger);" onclick="return confirm('Tolak permohonan pembatalan ini? Pesanan akan aktif kembali.')">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- notifikasi pesanan online -->
    @if ($pesananOnlinePerluAksi > 0)
        <div class="kartu mb-4" style="background: #FAF5EE; border-left: 5px solid var(--accent);">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3 style="color: var(--accent-dark); margin-bottom: 2px;">Ada {{ $pesananOnlinePerluAksi }} Pesanan Online Sedang Aktif</h3>
                    <div style="font-size: 13px; color: var(--text-muted);">
                        Pesanan baru masuk atau sedang diproses oleh kasir.
                    </div>
                </div>
                <a href="{{ route('admin.pemesanan.index') }}" class="btn-roti" style="font-size: 13px;">
                    Pantau Pesanan Online
                </a>
            </div>
        </div>
    @endif

    <!-- Ringkasan Angka Utama -->
    <div class="grid-stat">
        <div class="stat-box">
            <div class="stat-label">Penjualan Hari Ini</div>
            <div class="stat-angka angka" style="color: var(--accent);">
                Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}
            </div>
            <div class="stat-desc">Akumulasi kasir meja & online</div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-angka angka">
                {{ $jumlahTransaksiHariIni }}
            </div>
            <div class="stat-desc">{{ $jumlahOffline }} kasir meja · {{ $jumlahOnline }} online</div>
        </div>

        <div class="stat-box">
            <div class="stat-label">Peringatan Stok</div>
            <div class="stat-angka angka" style="color: {{ $produkStokMenipis->isEmpty() ? 'var(--text)' : 'var(--danger)' }};">
                {{ $produkStokMenipis->count() }}
            </div>
            <div class="stat-desc">
                {{ $produkStokMenipis->isEmpty() ? 'Semua stok aman' : 'Produk di bawah batas minimum' }}
            </div>
        </div>
    </div>

    <!-- Tabel Stok Menipis -->
    <div class="kartu">
        <div class="kartu-header">
            <h3>Stok Menipis / Perlu Ditambah</h3>
            @if (!$produkStokMenipis->isEmpty())
                <a href="{{ route('admin.stok.index') }}" class="btn-roti">
                    Kelola Stok
                </a>
            @endif
        </div>

        @if ($produkStokMenipis->isEmpty())
            <div style="color: var(--text-muted); padding: 12px 0;">
                Semua stok produk saat ini berada dalam batas aman.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Sisa Stok</th>
                            <th>Batas Minimal</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produkStokMenipis as $produk)
                            <tr>
                                <td style="font-weight: 600;">{{ $produk->nama }}</td>
                                <td style="color: var(--text-muted);">{{ $produk->kategori->nama ?? '-' }}</td>
                                <td class="angka">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="angka" style="color: {{ $produk->stok_cache <= 0 ? 'var(--danger)' : 'var(--warning)' }};">
                                        {{ $produk->stok_cache }}
                                    </span>
                                </td>
                                <td style="color: var(--text-muted);">{{ $produk->stok_minimum }}</td>
                                <td>
                                    @if ($produk->stok_cache <= 0)
                                        <span class="status status-habis">Habis</span>
                                    @else
                                        <span class="status status-menipis">Menipis</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.stok.tambah.form', $produk->id) }}" class="btn-roti">
                                        + Tambah
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
