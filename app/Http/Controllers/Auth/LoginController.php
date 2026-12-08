<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Jika staf sudah login, arahkan ke halaman kerja masing-masing
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('kasir.index');
        }

        // Jika pelanggan sudah login, arahkan ke welcome / katalog
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('welcome');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identitas' => 'required|string',
            'password' => 'required|string',
        ], [
            'identitas.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identitas = trim($request->identitas);
        $password = $request->password;

        // Apakah input berupa Email (Pelanggan) atau Username (Staf)?
        $isEmail = filter_var($identitas, FILTER_VALIDATE_EMAIL);

        if ($isEmail) {
            // 1. Coba Login sebagai PELANGGAN (Guard: pelanggan)
            if (Auth::guard('pelanggan')->attempt(['email' => $identitas, 'password' => $password], $request->boolean('remember'))) {
                $request->session()->regenerate();
                return redirect()->intended(route('welcome'))->with('sukses', 'Berhasil login sebagai pelanggan!');
            }

            return back()
                ->withInput($request->only('identitas'))
                ->withErrors(['identitas' => 'Email atau password pelanggan salah.']);
        } else {
            // 2. Coba Login sebagai STAF (Admin / Kasir) (Guard: web)
            if (Auth::guard('web')->attempt(['username' => $identitas, 'password' => $password])) {
                $karyawan = Auth::guard('web')->user();

                if (!$karyawan->aktif) {
                    Auth::guard('web')->logout();
                    return back()->withErrors(['identitas' => 'Akun karyawan Anda sudah nonaktif. Silakan hubungi Admin.']);
                }

                $request->session()->regenerate();

                return $karyawan->role === 'admin'
                    ? redirect()->route('admin.dashboard')
                    : redirect()->route('kasir.index');
            }

            return back()
                ->withInput($request->only('identitas'))
                ->withErrors(['identitas' => 'Username atau password staf salah.']);
        }
    }

   
    // Logout Bersih untuk Kedua Guard (Anti Session Residue)
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('pelanggan')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome')->with('sukses', 'Anda telah berhasil keluar (logout).');
    }
}