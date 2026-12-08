@extends('layouts.pelanggan')

@section('judul', 'Riwayat Pesanan Saya')

@section('konten')
<div class="container py-4" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: var(--text-main);">Pesanan Saya</h1>
            <p class="text-muted small mb-0">Pantau proses pembuatan roti dan riwayat pesanan Anda.</p>
        </div>
        <a href="{{ route('pelanggan.katalog') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
            + Pesan Lagi
        </a>
    </div>

    @forelse ($pesanans as $p)
        <div class="card border-0 shadow-sm rounded-4 mb-3 p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <span class="fw-bold font-monospace fs-6" style="color: var(--primary);">{{ $p->kode_pesanan }}</span>
                    <span class="text-muted small ms-2">{{ $p->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div>
                    @if ($p->status === 'menunggu')
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">Menunggu Konfirmasi</span>
                    @elseif ($p->status === 'diproses')
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">Sedang Disiapkan</span>
                    @elseif ($p->status === 'siap_diambil')
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Siap Diambil di Toko</span>
                    @elseif ($p->status === 'dikirim')
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1">Sedang Diantar Kurir</span>
                    @elseif ($p->status === 'selesai')
                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">Selesai</span>
                    @elseif ($p->status === 'menunggu_void')
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">Menunggu Pembatalan</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">Dibatalkan</span>
                    @endif
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top flex-wrap gap-2">
                <div>
                    <small class="text-muted d-block">{{ $p->jenis_pengambilan === 'cod' ? 'Diantar Kurir ke Rumah' : 'Ambil Mandiri di Toko' }}</small>
                    <span class="fw-bold font-monospace text-danger fs-6">Rp {{ number_format($p->total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('pelanggan.pesanan.show', $p->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1 fw-semibold">
                    Lihat Detail & Tracking
                </a>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
            <h5 class="fw-bold text-dark mb-2">Belum Ada Pesanan</h5>
            <p class="small text-muted mb-4">Anda belum memiliki riwayat pemesanan roti online. Pilih varian roti favorit Anda sekarang!</p>
            <div>
                <a href="{{ route('pelanggan.katalog') }}" class="btn-dalili text-decoration-none rounded-pill px-4 py-2">
                    Jelajahi Menu Roti
                </a>
            </div>
        </div>
    @endforelse

    @if ($pesanans->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $pesanans->withQueryString()->links() }}
        </div>
    @endif

</div>
@endsection