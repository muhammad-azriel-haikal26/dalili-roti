<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        // Jika pelanggan sudah login, lempar langsung ke halaman depan
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('welcome');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi ketat sesuai standar keamanan kita
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:pelanggans,email',
            'no_hp' => [
                'required',
                'string',
                'regex:/^(08|628)[0-9]{8,12}$/', // Wajib format HP Indonesia valid
            ],
            'password' => 'required|string|min:8|confirmed', // Wajib minimal 8 karakter & ada konfirmasi
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'no_hp.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid. Contoh: 08123456789 atau 628123456789.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Buat akun pelanggan baru (Password otomatis di-hash oleh cast Model Pelanggan)
        $pelanggan = Pelanggan::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => $validated['password'],
            'alamat' => $validated['alamat'] ?? null,
        ]);

        // Langsung auto-login ke guard pelanggan
        Auth::guard('pelanggan')->login($pelanggan);
        $request->session()->regenerate();

        return redirect()->route('login')->with('sukses', "Pendaftaran akun atas nama {$pelanggan->nama} berhasil! Silakan masuk dengan email dan password Anda.");
    }
}