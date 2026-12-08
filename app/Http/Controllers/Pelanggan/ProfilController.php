<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil & pengaturan akun pelanggan
     */
    public function index()
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $totalPesanan = $pelanggan->pesananOnlines()->count();
        $pesananAktif = $pelanggan->pesananOnlines()
            ->whereIn('status', ['menunggu', 'diproses', 'siap_diambil', 'dikirim'])
            ->count();

        return view('pelanggan.profil.index', compact('pelanggan', 'totalPesanan', 'pesananAktif'));
    }

    /**
     * Memperbarui data diri pelanggan (Nama, No HP, Alamat default)
     */
    public function update(Request $request)
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.profil')->with('sukses', 'Data profil Anda berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi (password) akun pelanggan
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        $request->validate([
            'current_password' => 'required|current_password:pelanggan',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak cocok.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $pelanggan->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('pelanggan.profil')->with('sukses_password', 'Password akun Anda berhasil diperbarui.');
    }
}
