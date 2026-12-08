@extends('layouts.kasir')

@section('judul', 'Detail Pesanan ' . $pesanan->kode_pesanan)

@section('konten')
<div class="container py-4" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('kasir.pesanan-online.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">
                 Kembali ke Antrean
            </a>
            <h1 class="h3 mb-0" style="color: var(--accent-dark, #3d2c1d); font-weight: 700;">
                {{ $pesanan->kode_pesanan }}
            </h1>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if ($pesanan->status !== 'dibatalkan')
                <a href="{{ route('kasir.pesanan-online.pdf', $pesanan->id) }}" class="btn-roti shadow-sm" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 7px 14px; font-size: 13px;">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span>Unduh Struk Box (PDF)</span>
                </a>
            @endif
            @if ($pesanan->status === 'menunggu')
                <span class="badge bg-warning text-dark fs-6">Menunggu Diproses</span>
            @elseif ($pesanan->status === 'diproses')
                <span class="badge bg-primary fs-6">Sedang Disiapkan</span>
            @elseif ($pesanan->status === 'siap_diambil')
                <span class="badge bg-info text-dark fs-6">Siap Diambil di Toko</span>
            @elseif ($pesanan->status === 'dikirim')
                <span class="badge bg-info text-dark fs-6">Sedang Dikirim Kurir</span>
            @elseif ($pesanan->status === 'selesai')
                <span class="badge bg-success fs-6">Selesai & Lunas</span>
            @elseif ($pesanan->status === 'menunggu_void')
                <span class="badge bg-warning text-dark fs-6">Menunggu Persetujuan VOID Admin</span>
            @else
                <span class="badge {{ $pesanan->is_refund_selesai ? 'bg-secondary' : 'bg-danger' }} fs-6">
                    {{ $pesanan->is_refund_selesai ? 'Dibatalkan (Refund Selesai)' : 'Dibatalkan' }}
                </span>
            @endif
        </div>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

@php
    $noHpRaw = $pesanan->pelanggan->no_hp ?? '';
    $noHpClean = preg_replace('/[^0-9]/', '', $noHpRaw);
    if (str_starts_with($noHpClean, '0')) {
        $noHpWa = '62' . substr($noHpClean, 1);
    } elseif (str_starts_with($noHpClean, '8')) {
        $noHpWa = '62' . $noHpClean;
    } else {
        $noHpWa = $noHpClean;
    }

    if ($pesanan->status === 'siap_diambil') {
        $pesanWa = "Halo Kak {$pesanan->pelanggan->nama},\n\nPesanan {$toko['nama']} Anda ({$pesanan->kode_pesanan}) sudah selesai dikemas dan siap diambil di meja kasir toko ya. Silakan sebutkan kode pesanan kepada kasir saat mengambil.\n\nTerima kasih!";
    } elseif ($pesanan->status === 'dikirim') {
        $pesanWa = "Halo Kak {$pesanan->pelanggan->nama},\n\nKurir kami sedang menuju ke alamat Anda untuk mengantarkan pesanan roti ({$pesanan->kode_pesanan}). Pembayaran QRIS Anda telah lunas, Anda tinggal menerima roti saat kurir tiba di alamat Anda.\n\nTerima kasih!";
    } else {
        $pesanWa = "Halo Kak {$pesanan->pelanggan->nama},\n\nKami dari {$toko['nama']} mengonfirmasi pesanan roti online Anda ({$pesanan->kode_pesanan}). Pesanan Anda sudah terverifikasi lunas dan sedang kami proses.\n\nTerima kasih!";
    }
    $urlWa = "https://wa.me/{$noHpWa}?text=" . urlencode($pesanWa);
@endphp

    <!-- kartu informasi pengiriman dan pelanggan -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold py-3">Informasi Pemesan & Pengambilan</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="text-muted small">Nama Pelanggan</label>
                    <div class="fw-bold fs-6">{{ $pesanan->pelanggan->nama }}</div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">Nomor WhatsApp / HP</label>
                    <div class="fw-bold fs-6">
                        <a href="{{ $urlWa }}" target="_blank" class="text-decoration-none text-success">
                            {{ $pesanan->pelanggan->no_hp }} 
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">Metode Pengambilan</label>
                    <div>
                        @if ($pesanan->jenis_pengambilan === 'cod')
                            <span class="badge bg-info text-dark">Diantar Kurir ke Rumah</span>
                        @else
                            <span class="badge bg-secondary">Pelanggan Ambil Sendiri di Toko</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="text-muted small">Metode Pembayaran</label>
                    <div>
                        <span class="badge bg-success">QRIS (Lunas Otomatis via Midtrans)</span>
                    </div>
                </div>
                @if ($pesanan->jenis_pengambilan === 'cod')
                    <div class="col-12">
                        <label class="text-muted small">Alamat Pengantaran Kurir</label>
                        <div class="p-2 rounded bg-light border">{{ $pesanan->alamat_pengiriman ?? $pesanan->pelanggan->alamat ?? '-' }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- roti yang harus disiapkan -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light fw-bold py-3 d-flex justify-content-between align-items-center">
            <span>Rincian Roti yang Harus Dibungkus</span>
            <span class="badge bg-secondary">{{ $pesanan->details->sum('qty') }} pcs roti</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Roti</th>
                        <th class="text-center">Jumlah (Qty)</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesanan->details as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->nama_produk }}</td>
                            <td class="text-center">
                                <span class="badge bg-dark fs-6 px-3 py-2">× {{ $item->qty }}</span>
                            </td>
                            <td class="text-end font-monospace">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end font-monospace fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light font-monospace">
                    <tr>
                        <td colspan="3" class="text-end">Subtotal Belanja:</td>
                        <td class="text-end fw-bold">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if ($pesanan->ongkir > 0)
                        <tr>
                            <td colspan="3" class="text-end">Ongkos Kirim Kurir (Flat):</td>
                            <td class="text-end fw-bold">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="table-success fs-5">
                        <td colspan="3" class="text-end fw-bold">TOTAL BAYAR (LUNAS QRIS):</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- aksi kasir --->
    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded border">
        <div>
            @if (!in_array($pesanan->status, ['selesai', 'dibatalkan', 'menunggu_void']))
                <button type="button" class="btn btn-danger px-4 py-2 fw-bold rounded-3 shadow-sm" style="background: #dc3545; border-color: #dc3545; color: #ffffff; display: inline-flex; align-items: center; gap: 8px;" data-bs-toggle="modal" data-bs-target="#modalBatal">
                    <i class="bi bi-x-circle-fill"></i>
                    <span>Ajukan Pembatalan (VOID)</span>
                </button>
            @elseif ($pesanan->status === 'menunggu_void')
                <span class="badge bg-warning text-dark p-2" style="font-size: 13px;">
                     Menunggu Persetujuan Pembatalan (ACC) dari Admin
                </span>
            @elseif ($pesanan->status === 'dibatalkan')
                @if ($pesanan->is_refund_selesai)
                    <span class="badge bg-success p-2" style="font-size: 13px;">
                        <i class="bi bi-check-circle-fill me-1"></i> Pesanan Dibatalkan & Refund Selesai
                    </span>
                @else
                    <span class="badge bg-danger p-2" style="font-size: 13px;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Pesanan Dibatalkan (Menunggu Refund Admin)
                    </span>
                @endif
            @endif
        </div>
        <div class="d-flex gap-2">
            @if ($pesanan->status === 'menunggu')
                <form method="POST" action="{{ route('kasir.pesanan-online.proses', $pesanan->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                         Proses & Ambilkan Roti
                    </button>
                </form>
            @elseif ($pesanan->status === 'diproses')
                @if ($pesanan->jenis_pengambilan === 'ambil_sendiri')
                    <form method="POST" action="{{ route('kasir.pesanan-online.siap', $pesanan->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-info text-dark px-4 py-2 fw-bold">
                             Roti Selesai Dibungkus & Siap Diambil
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('kasir.pesanan-online.siap', $pesanan->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-info text-dark px-4 py-2 fw-bold">
                             Serahkan ke Kurir & Mulai Pengiriman
                        </button>
                    </form>
                @endif
            @elseif (in_array($pesanan->status, ['siap_diambil', 'dikirim']))
                <a href="{{ $urlWa }}" target="_blank" class="btn btn-outline-success px-3 py-2 fw-bold">
                    Kirim WA ke Pelanggan
                </a>
                <form method="POST" action="{{ route('kasir.pesanan-online.selesai', $pesanan->id) }}" onsubmit="return confirm('Konfirmasi: Roti sudah diserahkan ke pembeli/kurir?')">
                    @csrf
                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                        Serahkan Roti & Selesai
                    </button>
                </form>
            @endif
        </div>
    </div>

</div>

<!-- modal pengajuan pembatalan pesanan -->
@if (!in_array($pesanan->status, ['selesai', 'dibatalkan', 'menunggu_void']))
<div class="modal fade" id="modalBatal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('kasir.pesanan-online.batalkan', $pesanan->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Ajukan Pembatalan (VOID) {{ $pesanan->kode_pesanan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning py-2 mb-3" style="font-size: 12.5px;">
                        Karena pesanan telah lunas via QRIS, pembatalan memerlukan persetujuan (ACC) dari Admin toko agar proses refund dana pelanggan dapat dikonfirmasi.
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alasan Pengajuan Pembatalan *</label>
                        <textarea name="alasan_pembatalan" class="form-control" rows="3" placeholder="Contoh: Pembeli minta dibatalkan via chat / Varian roti habis" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Kirim Pengajuan ke Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection