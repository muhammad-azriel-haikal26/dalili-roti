@extends('layouts.kasir')

@section('judul', 'Antrean Pesanan Online')

@section('konten')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1" style="color: var(--accent-dark, #3d2c1d); font-weight: 700;">Pesanan Online</h1>
            <p class="text-muted mb-0">Kelola antrean pesanan website untuk disiapkan dan diserahkan ke pelanggan/kurir.</p>
        </div>
        <div>
            <a href="{{ route('kasir.pesanan-online.index', ['status' => $statusAktif]) }}" class="btn btn-outline-secondary btn-sm">
                 Refresh Antrean
            </a>
        </div>
    </div>

    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- tab filter status -->
    <ul class="nav nav-pills mb-4" style="gap: 8px;">
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'menunggu' ? 'active bg-warning text-dark' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'menunggu']) }}" style="font-weight: 600;">
                Menunggu ({{ $jumlahMenunggu }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'diproses' ? 'active bg-primary text-white' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'diproses']) }}" style="font-weight: 600;">
                Sedang Disiapkan ({{ $jumlahDiproses }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'siap' ? 'active bg-info text-dark' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'siap']) }}" style="font-weight: 600;">
                Siap / Dikirim ({{ $jumlahSiap }})
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'selesai' ? 'active bg-success text-white' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'selesai']) }}" style="font-weight: 600;">
                Selesai Hari Ini ({{ $jumlahSelesai }})
            </a>
        </li>
        @if ($jumlahVoid > 0)
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'menunggu_void' ? 'active bg-warning text-dark' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'menunggu_void']) }}" style="font-weight: 600;">
                Menunggu Void ({{ $jumlahVoid }})
            </a>
        </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'dibatalkan' ? 'active bg-danger text-white' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'dibatalkan']) }}" style="font-weight: 600;">
                Dibatalkan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $statusAktif === 'semua' ? 'active bg-dark text-white' : 'bg-light text-dark' }}" 
               href="{{ route('kasir.pesanan-online.index', ['status' => 'semua']) }}" style="font-weight: 600;">
                Semua Riwayat
            </a>
        </li>
    </ul>

    <!-- tabel pesanan -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Waktu Masuk</th>
                        <th>Pelanggan</th>
                        <th>Pengambilan</th>
                        <th>Metode Bayar</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $p)
                        <tr>
                            <td>
                                <strong style="color: var(--primary, #c27803);">{{ $p->kode_pesanan }}</strong>
                            </td>
                            <td>
                                <div style="font-size: 13px;">{{ $p->created_at->format('H:i') }} WIB</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $p->created_at->format('d M Y') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $p->pelanggan->nama ?? '-' }}</div>
                                <div class="text-muted" style="font-size: 12px;"> {{ $p->pelanggan->no_hp ?? '-' }}</div>
                            </td>
                            <td>
                                @if ($p->jenis_pengambilan === 'cod')
                                    <span class="badge bg-info text-dark">Diantar Kurir</span>
                                @else
                                    <span class="badge bg-secondary">Ambil di Toko</span>
                                @endif
                            </td>
                            <td>
                                @if ($p->metode_bayar === 'qris')
                                    <span class="badge bg-success">QRIS (Lunas)</span>
                                @else
                                    <span class="badge bg-warning text-dark">Cash (Bayar di Kasir)</span>
                                @endif
                            </td>
                            <td class="fw-bold" style="font-family: monospace; font-size: 14px;">
                                Rp {{ number_format($p->total, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($p->status === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif ($p->status === 'diproses')
                                    <span class="badge bg-primary">Sedang Disiapkan</span>
                                @elseif ($p->status === 'siap_diambil')
                                    <span class="badge bg-info text-dark">Siap Diambil</span>
                                @elseif ($p->status === 'dikirim')
                                    <span class="badge bg-info text-dark">Sedang Dikirim</span>
                                @elseif ($p->status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif ($p->status === 'menunggu_void')
                                    <span class="badge bg-warning text-dark">Menunggu Void</span>
                                @else
                                    <span class="badge bg-danger">Batal</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('kasir.pesanan-online.show', $p->id) }}" class="btn btn-sm btn-outline-dark">
                                        Rincian Roti
                                    </a>

                                    @if ($p->status === 'menunggu')
                                        <form method="POST" action="{{ route('kasir.pesanan-online.proses', $p->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                 Proses
                                            </button>
                                        </form>
                                    @elseif ($p->status === 'diproses')
                                        @if ($p->jenis_pengambilan === 'ambil_sendiri')
                                            <form method="POST" action="{{ route('kasir.pesanan-online.siap', $p->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-info text-dark fw-bold">
                                                     Siap Diambil
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('kasir.pesanan-online.siap', $p->id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-info text-dark fw-bold">
                                                     Kirim Pesanan
                                                </button>
                                            </form>
                                        @endif
                                    @elseif (in_array($p->status, ['siap_diambil', 'dikirim']))
                                        <form method="POST" action="{{ route('kasir.pesanan-online.selesai', $p->id) }}" class="d-inline" onsubmit="return confirm('Konfirmasi: Roti sudah diserahkan ke pelanggan atau kurir?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success fw-bold">
                                                 Selesai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                 Tidak ada pesanan dengan status <strong>"{{ ucfirst($statusAktif) }}"</strong> saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pesanans->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $pesanans->withQueryString()->links() }}
            </div>
        @endif
    </div>

</div>
@endsection