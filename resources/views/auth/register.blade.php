<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pelanggan - {{ $toko['nama'] }}</title>
    <style>
        :root {
            --primary: #c27803;
            --primary-hover: #9e6002;
            --bg: #fdfaf6;
            --card-bg: #ffffff;
            --border: #f0e6d6;
            --text-main: #3d2c1d;
            --text-muted: #857361;
            --danger: #dc3545;
            --danger-bg: #fff5f5;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body {
            background-color: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .register-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(194, 120, 3, 0.08);
            width: 100%;
            max-width: 480px;
            padding: 32px;
        }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { font-size: 24px; color: var(--primary); margin-bottom: 6px; }
        .header p { font-size: 14px; color: var(--text-muted); }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            color: var(--text-main);
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(194, 120, 3, 0.15);
        }
        .error-text { color: var(--danger); font-size: 12px; margin-top: 4px; display: block; }
        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: var(--primary-hover); }
        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 11px;
            background: #ffffff;
            border: 1px solid #dadce0;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #3c4043;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s, box-shadow 0.2s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            margin-bottom: 4px;
        }
        .btn-google:hover {
            background: #f8f9fa;
            border-color: #c6c9ce;
            box-shadow: 0 1px 4px rgba(0,0,0,0.12);
            color: #202124;
        }
        .footer-links { text-align: center; margin-top: 20px; font-size: 13px; color: var(--text-muted); }
        .footer-links a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="header">
        <h1>Daftar Akun Pelanggan</h1>
        <p>Pesan roti favorit Anda secara online dengan mudah</p>
    </div>

    <a href="{{ route('auth.google') }}" class="btn-google">
        <svg width="18" height="18" viewBox="0 0 24 24">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
        </svg>
        <span>Daftar Instan dengan Google</span>
    </a>

    <div style="display: flex; align-items: center; margin: 18px 0;">
        <div style="flex: 1; height: 1px; background: var(--border);"></div>
        <span style="padding: 0 10px; font-size: 12px; color: var(--text-muted); text-transform: uppercase;">atau isi form manual</span>
        <div style="flex: 1; height: 1px; background: var(--border);"></div>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Budi Santoso" required>
            @error('nama') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="email">Alamat Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Contoh: budi@gmail.com" required>
            @error('email') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor WhatsApp / HP *</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890" required>
            @error('no_hp') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Pengiriman (Bisa diisi nanti)</label>
            <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap rumah atau kantor Anda">{{ old('alamat') }}</textarea>
            @error('alamat') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password (Minimal 8 Karakter) *</label>
            <input type="password" id="password" name="password" placeholder="Buat password aman" required>
            @error('password') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi Password *</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password" required>
        </div>

        <button type="submit" class="btn-submit">Daftar Sekarang</button>
    </form>

    <div class="footer-links">
        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        <div style="margin-top: 10px;">
            <a href="{{ route('welcome') }}" style="color: var(--text-muted); font-weight: 400;">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

</body>
</html>