<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Mengarahkan pelanggan ke halaman persetujuan login Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Menangani callback respon dari Google setelah otorisasi berhasil
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'identitas' => 'Gagal masuk menggunakan Google. Silakan coba lagi atau gunakan login manual.',
            ]);
        }

        // 1. Cek apakah pelanggan sudah pernah login dengan google_id ini
        $pelanggan = Pelanggan::where('google_id', $googleUser->getId())->first();

        if (!$pelanggan) {
            // 2. Jika belum ada google_id, cek apakah email-nya sudah terdaftar sebelumnya (Auto-Linking)
            $pelanggan = Pelanggan::where('email', $googleUser->getEmail())->first();

            if ($pelanggan) {
                // Tautkan akun lama dengan Google ID dan perbarui foto avatar
                $pelanggan->update([
                    'google_id' => $googleUser->getId(),
                    'foto_avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                // 3. Pelanggan baru: Daftarkan otomatis secara instan
                $pelanggan = Pelanggan::create([
                    'nama' => $googleUser->getName() ?: 'Pelanggan Roti Dalili',
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'foto_avatar' => $googleUser->getAvatar(),
                    'password' => bcrypt(Str::random(24)),
                    'no_hp' => null,
                ]);
            }
        } else {
            // Perbarui foto avatar jika ada perubahan
            if ($googleUser->getAvatar() && $pelanggan->foto_avatar !== $googleUser->getAvatar()) {
                $pelanggan->update(['foto_avatar' => $googleUser->getAvatar()]);
            }
        }

        // 4. Buat sesi login untuk guard pelanggan
        Auth::guard('pelanggan')->login($pelanggan, true);
        request()->session()->regenerate();

        return redirect()->intended(route('welcome'))->with('sukses', "Selamat datang, {$pelanggan->nama}! Anda berhasil masuk menggunakan akun Google.");
    }
}
