<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $toko = Pengaturan::toko();

        return view('admin.pengaturan.index', [
            'toko' => $toko,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'alamat_toko' => 'required|string|max:500',
            'ongkir_flat' => 'required|numeric|min:0',
            'no_wa_kasir' => 'required|string|max:25',
            'no_wa_admin' => 'required|string|max:25',
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'alamat_toko.required' => 'Alamat lengkap toko wajib diisi.',
            'ongkir_flat.required' => 'Tarif ongkir wajib diisi.',
            'ongkir_flat.min' => 'Tarif ongkir tidak boleh bernilai negatif.',
            'no_wa_kasir.required' => 'Nomor WhatsApp kasir wajib diisi.',
            'no_wa_admin.required' => 'Nomor WhatsApp admin wajib diisi.',
        ]);

        // Normalisasi nomor WA ke format internasional 628...
        $waKasir = Pengaturan::formatWa($validated['no_wa_kasir']);
        $waAdmin = Pengaturan::formatWa($validated['no_wa_admin']);

        if (!preg_match('/^628[0-9]{7,13}$/', $waKasir)) {
            return back()->withInput()->withErrors([
                'no_wa_kasir' => 'Format nomor WhatsApp kasir tidak valid. Contoh yang benar: 081234567890 atau 6281234567890.',
            ]);
        }

        if (!preg_match('/^628[0-9]{7,13}$/', $waAdmin)) {
            return back()->withInput()->withErrors([
                'no_wa_admin' => 'Format nomor WhatsApp admin tidak valid. Contoh yang benar: 081234567890 atau 6281234567890.',
            ]);
        }

        Pengaturan::simpan('nama_toko', trim($validated['nama_toko']), 'Nama brand/toko utama yang tampil di web & struk');
        Pengaturan::simpan('alamat_toko', trim($validated['alamat_toko']), 'Alamat fisik gerai toko');
        Pengaturan::simpan('ongkir_flat', (string) (int) $validated['ongkir_flat'], 'Tarif ongkir flat untuk pesanan online delivery (COD)');
        Pengaturan::simpan('no_wa_kasir', $waKasir, 'Nomor WhatsApp bisnis layanan kasir & pesanan');
        Pengaturan::simpan('no_wa_admin', $waAdmin, 'Nomor WhatsApp bisnis admin untuk pengembalian dana (refund) & keluhan');

        return redirect()->route('admin.pengaturan.index')
            ->with('sukses', 'Pengaturan toko berhasil diperbarui dan langsung diterapkan ke seluruh sistem.');
    }
}
