<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @if ($status === 'belum_buka')
            Toko Belum Dibuka — {{ $toko['nama'] }}
        @elseif ($status === 'tutup')
            Toko Sudah Tutup — {{ $toko['nama'] }}
        @else
            Shift Kasir Terkunci — {{ $toko['nama'] }}
        @endif
    </title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
    <style>
        body {
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .kartu-status {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px 28px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 4px 16px rgba(43, 35, 32, 0.05);
            text-align: center;
        }

        .icon-bulat {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>

    <div class="kartu-status">
        <!-- Logo Kecil -->
        <div style="font-size: 13px; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
            {{ $toko['nama'] }} · Kasir
        </div>

        @if ($status === 'belum_buka')
            <!-- status 1 toko belum dibuka -->
            <div class="icon-bulat" style="background: #FEF3C7; color: #D97706;">
                ⏳
            </div>
            <h1 style="font-size: 20px; font-weight: 700; color: var(--text); margin-bottom: 8px;">
                Toko Belum Dibuka
            </h1>
            <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 22px;">
                Operasional toko hari ini sedang dalam persiapan oleh Admin/Owner. Tombol buka shift akan tersedia otomatis setelah Admin membuka toko.
            </p>

            <div class="p-3 mb-4 text-start" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Tanggal:</span>
                    <strong>{{ today()->translatedFormat('l, d M Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kasir Login:</span>
                    <strong>{{ Auth::user()->nama }}</strong>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('kasir.index') }}" class="btn-roti-outline" style="font-size: 13px; padding: 7px 16px;">
                    ↻ Refresh Halaman
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-roti" style="font-size: 13px; padding: 7px 18px; background: #6b7280; border-color: #6b7280;">
                        Logout
                    </button>
                </form>
            </div>

        @elseif ($status === 'tutup')
            <!-- status 2 : toko sudah tutup -->
            <div class="icon-bulat" style="background: #FEE2E2; color: #DC2626;">
                🛑
            </div>
            <h1 style="font-size: 20px; font-weight: 700; color: var(--text); margin-bottom: 8px;">
                Toko Sudah Tutup
            </h1>
            <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 22px;">
                Operasional toko untuk hari ini telah selesai dan ditutup oleh Admin. Terima kasih atas kerja keras Anda hari ini!
            </p>

            <div class="p-3 mb-4 text-start" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px;">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Status Operasional:</span>
                    <span class="badge" style="background: #FEE2E2; color: #DC2626;">Selesai / Tutup</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kasir Login:</span>
                    <strong>{{ Auth::user()->nama }}</strong>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
                    @csrf
                    <button type="submit" class="btn-roti w-100" style="font-size: 13px; padding: 8px 18px; background: #6b7280; border-color: #6b7280;">
                        Logout Kasir
                    </button>
                </form>
            </div>

        @else
            <!-- status 3 : shift terkunci -->
            <div class="icon-bulat" style="background: #FEF3C7; color: #B5652E;">
                🔐
            </div>
            <h1 style="font-size: 20px; font-weight: 700; color: var(--text); margin-bottom: 8px;">
                Shift Kasir Sedang Aktif
            </h1>
            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 20px;">
                Toko {{ $toko['nama'] }} hanya mengizinkan <strong>1 kasir aktif</strong> dalam satu waktu demi akurasi rekonsiliasi uang fisik laci kas.
            </p>

            @if(isset($shiftAktif) && $shiftAktif)
                <div class="p-3 mb-4 text-start" style="background: #FAF5EE; border-left: 4px solid var(--accent); border-radius: 6px; font-size: 12.5px;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Kasir Bertugas:</span>
                        <strong style="color: var(--accent-dark);">{{ $shiftAktif->karyawan->nama ?? 'Kasir Lain' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Jam Mulai Shift:</span>
                        <strong>{{ $shiftAktif->jam_mulai ? $shiftAktif->jam_mulai->format('H:i') : '-' }} WIB</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Modal Awal Laci:</span>
                        <strong>Rp {{ number_format($shiftAktif->modal_awal, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @endif

            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 20px;">
                Jika Anda bergantian jadwal tugas, silakan minta kasir yang sedang bertugas untuk melakukan <strong>Tutup Shift & Serah Terima Kas</strong> terlebih dahulu.
            </p>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('kasir.index') }}" class="btn-roti-outline" style="font-size: 13px; padding: 7px 16px;">
                    ↻ Cek Ulang
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-roti" style="font-size: 13px; padding: 7px 18px; background: #6b7280; border-color: #6b7280;">
                        Logout
                    </button>
                </form>
            </div>
        @endif
    </div>

</body>
</html>
