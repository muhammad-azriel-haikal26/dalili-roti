<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Shift;
use App\Models\BukaToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureShiftActive
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek status operasional toko hari ini
        $statusToko = BukaToko::statusHariIni();

        if ($statusToko === 'belum_buka') {
            return response()->view('kasir.status-toko', [
                'status' => 'belum_buka',
            ]);
        }

        if ($statusToko === 'tutup') {
            return response()->view('kasir.status-toko', [
                'status' => 'tutup',
            ]);
        }

        // 2. Toko Buka: Terapkan aturan Single Active Shift (Maksimal 1 Shift Aktif)
        $shiftSedangAktif = Shift::where('status', 'berlangsung')->with('karyawan')->first();

        if ($shiftSedangAktif) {
            // Jika ada shift aktif, pastikan milik kasir yang login saat ini
            if ($shiftSedangAktif->karyawan_id === Auth::id()) {
                $request->merge(['shift_aktif' => $shiftSedangAktif]);
                return $next($request);
            }

            // Jika milik kasir lain, kunci akses transaksi dan tampilkan info serah terima
            return response()->view('kasir.status-toko', [
                'status' => 'shift_terkunci',
                'shiftAktif' => $shiftSedangAktif,
            ]);
        }

        // 3. Belum ada kasir yang buka shift -> arahkan untuk buka shift
        return redirect()->route('kasir.shift.create');
    }
}
