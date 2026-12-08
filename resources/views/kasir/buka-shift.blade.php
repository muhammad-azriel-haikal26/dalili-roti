<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buka Shift — {{ $toko['nama'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        .kartu-buka-shift {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 30px 28px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 4px 12px rgba(43, 35, 32, 0.04);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(181, 101, 46, 0.15);
        }
    </style>
</head>
<body>

    <div class="kartu-buka-shift">
        <!-- Header Kecil -->
        <div class="mb-3 text-center">
            <div style="font-size: 14px; font-weight: 700; color: var(--accent); text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $toko['nama'] }}
            </div>
            <h1 style="font-size: 20px; font-weight: 700; margin: 4px 0 0 0; color: var(--text);">
                Buka Shift Kasir
            </h1>
            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
                Kasir bertugas: <strong>{{ Auth::user()->nama }}</strong>
            </div>
        </div>

        @php
            $infoBukaToko = \App\Models\BukaToko::whereDate('tanggal_operasional', today())->first();
        @endphp

        @if ($infoBukaToko && $infoBukaToko->catatan)
            <div class="alert alert-warning py-2 px-3 mb-3 d-flex align-items-start gap-2" style="font-size: 12.5px; border-radius: 8px; text-align: left; background: #fef9c3; border: 1px solid #fde047; color: #854d0e;">
                <i class="bi bi-pin-angle-fill text-warning mt-1"></i>
                <div>
                    <strong>Pesan/Catatan Admin Hari Ini:</strong><br>
                    <em>"{{ $infoBukaToko->catatan }}"</em>
                </div>
            </div>
        @endif

        <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 20px; text-align: center;">
            Masukkan uang modal kembalian awal yang ada di laci sebelum mulai melayani pembeli.
        </p>

        <!-- Form Buka Shift -->
        <form method="POST" action="{{ route('kasir.shift.store') }}">
            @csrf

            <div class="mb-3">
                <label for="modal_awal" class="form-label" style="font-size: 13px; font-weight: 600;">
                    Modal Kas Awal di Laci (Rp)
                </label>
                <input
                    type="number"
                    id="modal_awal"
                    name="modal_awal"
                    class="form-control angka"
                    value="{{ old('modal_awal', 200000) }}"
                    placeholder="Contoh: 200000"
                    min="0"
                    step="1000"
                    style="font-size: 16px; padding: 10px 12px; border: 1px solid var(--border);"
                    required
                    autofocus
                >
                @error('modal_awal')
                    <div style="color: var(--danger); font-size: 12.5px; margin-top: 4px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn-roti w-100" style="padding: 10px; font-size: 14px; margin-bottom: 10px;">
                Mulai Buka Shift
            </button>
        </form>

        <!-- Tombol Logout / Keluar -->
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn-roti-outline w-100" style="padding: 8px; font-size: 13px; border: none; color: var(--text-muted);">
                Keluar / Ganti Akun
            </button>
        </form>
    </div>

</body>
</html>
