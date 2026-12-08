@extends('layouts.admin')

@section('judul', 'Monitoring Pesanan Online')

@section('konten')
<div class="konten-header">
    <h1>Monitoring Pesanan Online</h1>
    <div class="subjudul">Pantau seluruh aktivitas pesanan website dan performa delivery pelanggan.</div>
</div>

<!-- notif langsung flash massage -->
@if (session('sukses'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <strong>✓ Berhasil:</strong> {{ session('sukses') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
        <strong>✕ Peringatan:</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- acc void yang membutuhkan konfirmasi -->
@if (isset($permintaanVoidOnline) && $permintaanVoidOnline->count() > 0)
    <div class="kartu mb-4" style="border-left: 4px solid #ea580c; background: #fffaf0;">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span style="background: #ea580c; color: white; border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">!</span>
                <h3 class="mb-0 fs-5" style="color: #9a3412;">Permintaan Pembatalan (VOID) Pesanan Online Perlu Konfirmasi</h3>
            </div>
            <span class="badge" style="background: #ffedd5; color: #9a3412; font-size: 12px; padding: 6px 12px; border-radius: 20px;">
                {{ $permintaanVoidOnline->count() }} Permintaan
            </span>
        </div>

        <div class="p-2 mb-3 small" style="color: var(--text);">
            Pelanggan/Kasir mengajukan pembatalan pesanan online QRIS berikut. Jika disetujui (ACC), stok roti otomatis kembali ke etalase dan Admin wajib memproses refund dana ke pelanggan.
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0" style="background: #ffffff; border-radius: 6px;">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total Bayar (Refund)</th>
                        <th>Pemohon & Alasan</th>
                        <th style="text-align: right; width: 160px;">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permintaanVoidOnline as $pvo)
                        <tr>
                            <td style="font-weight: 600;">
                                <a href="{{ route('admin.pemesanan.show', $pvo->id) }}" style="color: var(--primary, #c27803); text-decoration: none;">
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
                                        <button type="submit" class="btn btn-sm btn-success fw-bold px-2 py-1" style="font-size: 12px;" onclick="return confirm('Setujui pembatalan pesanan online ini? Roti akan dikembalikan ke etalase dan Anda harus me-refund dana pelanggan.')">
                                            ACC
                                        </button>
                                    </form>

                                    <!-- Form Tolak -->
                                    <form method="POST" action="{{ route('admin.void-online.tolak', $pvo->id) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 12px;" onclick="return confirm('Tolak permohonan pembatalan ini? Pesanan akan aktif kembali.')">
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

<!-- kartu statistik online -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="kartu">
            <div class="text-muted small mb-1">
                @if ($isFilterTanggal)
                    <i class="bi bi-calendar-check me-1"></i> Omset Online Sukses (Periode Terpilih)
                @else
                    <i class="bi bi-calendar-event me-1"></i> Omset Online Sukses Hari Ini
                @endif
            </div>
            <div class="angka fs-3 fw-bold" style="color: var(--primary, #c27803);">
                Rp {{ number_format($totalOmsetOnline, 0, ',', '.') }}
            </div>
            @if ($isFilterTanggal)
                <div class="text-muted" style="font-size: 11.5px; margin-top: 4px;">
                    Periode: {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') : 'Awal' }} s/d {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') : 'Sekarang' }}
                </div>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="kartu">
            <div class="text-muted small mb-1">
                @if ($isFilterTanggal)
                    <i class="bi bi-box-seam me-1"></i> Total Pesanan Web (Periode Terpilih)
                @else
                    <i class="bi bi-box-seam me-1"></i> Total Pesanan Web Masuk Hari Ini
                @endif
            </div>
            <div class="angka fs-3 fw-bold">
                {{ $totalPesananCount }} Pesanan
            </div>
            @if ($isFilterTanggal)
                <div class="text-muted" style="font-size: 11.5px; margin-top: 4px;">
                    Mencakup semua status pesanan dalam rentang tanggal terpilih
                </div>
            @endif
        </div>
    </div>
</div>

<div class="kartu">
    <!-- filter dan pencarian -->
    <form method="GET" action="{{ route('admin.pemesanan.index') }}" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-lg-3 col-md-6 col-12">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Data</label>
                <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Kode / Nama / No HP..." style="font-size: 13.5px; padding: 7px 12px;">
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <label class="form-label small fw-semibold text-muted mb-1">Status Pesanan</label>
                <select name="status" class="form-select" style="font-size: 13.5px; padding: 7px 12px;">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ $statusDipilih === 'menunggu' ? 'selected' : '' }}>Menunggu Diproses</option>
                    <option value="diproses" {{ $statusDipilih === 'diproses' ? 'selected' : '' }}>Sedang Disiapkan</option>
                    <option value="siap_diambil" {{ $statusDipilih === 'siap_diambil' ? 'selected' : '' }}>Siap Diambil di Toko</option>
                    <option value="dikirim" {{ $statusDipilih === 'dikirim' ? 'selected' : '' }}>Sedang Dikirim Kurir</option>
                    <option value="selesai" {{ $statusDipilih === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="menunggu_void" {{ $statusDipilih === 'menunggu_void' ? 'selected' : '' }}>Menunggu VOID</option>
                    <option value="dibatalkan" {{ $statusDipilih === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control" style="font-size: 13px; padding: 6.5px 10px;">
            </div>
            <div class="col-lg-2 col-md-4 col-6">
                <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control" style="font-size: 13px; padding: 6.5px 10px;">
            </div>
            <div class="col-lg-2 col-md-4 col-12 d-flex gap-2">
                <button type="submit" class="btn-roti flex-fill d-flex align-items-center justify-content-center gap-1" style="font-size: 13px; padding: 7px 12px; height: 38px;">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-center" style="font-size: 13px; padding: 7px 14px; height: 38px;" title="Reset Semua Filter">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Waktu</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Diproses Oleh</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $p)
                    <tr>
                        <td class="fw-bold" style="color: var(--primary);">{{ $p->kode_pesanan }}</td>
                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div>{{ $p->pelanggan->nama ?? '-' }}</div>
                            <small class="text-muted">{{ $p->pelanggan->no_hp ?? '-' }}</small>
                        </td>
                        <td>
                            <div>{{ strtoupper($p->metode_bayar) }}</div>
                            <small class="text-muted">{{ $p->jenis_pengambilan === 'cod' ? 'Diantar Kurir' : 'Ambil di Toko' }}</small>
                        </td>
                        <td class="angka fw-bold">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                        <td>
                            @if ($p->diprosesOleh)
                                <span class="badge bg-light text-dark border">👤 {{ $p->diprosesOleh->nama }}</span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($p->status === 'menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif ($p->status === 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif ($p->status === 'siap_diambil')
                                <span class="badge bg-info text-dark"> Siap Diambil</span>
                            @elseif ($p->status === 'dikirim')
                                <span class="badge bg-info text-dark"> Sedang Dikirim</span>
                            @elseif ($p->status === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif ($p->status === 'menunggu_void')
                                <span class="badge bg-warning text-dark"> Menunggu VOID</span>
                            @else
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.pemesanan.show', $p->id) }}" class="btn-roti" style="padding: 4px 10px; font-size: 13px;">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data pesanan online.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($pesanans->hasPages())
        <div class="mt-4">
            {{ $pesanans->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection