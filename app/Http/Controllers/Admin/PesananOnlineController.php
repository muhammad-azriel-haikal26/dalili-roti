<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesananOnline;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananOnlineController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari = $request->query('cari');
        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        $query = PesananOnline::with(['pelanggan', 'diprosesOleh']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('kode_pesanan', 'like', "%{$cari}%")
                  ->orWhereHas('pelanggan', function ($qp) use ($cari) {
                      $qp->where('nama', 'like', "%{$cari}%")
                         ->orWhere('no_hp', 'like', "%{$cari}%");
                  });
            });
        }

        if ($tanggalMulai) {
            $query->whereDate('created_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $query->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $pesanans = $query->orderByDesc('created_at')->paginate(20)->appends($request->query());

        // Ringkasan Finansial: Menyesuaikan filter tanggal jika ada, default Hari Ini jika tidak ada
        $isFilterTanggal = !empty($tanggalMulai) || !empty($tanggalSelesai);

        $queryRingkasan = PesananOnline::query();
        if ($tanggalMulai) {
            $queryRingkasan->whereDate('created_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $queryRingkasan->whereDate('created_at', '<=', $tanggalSelesai);
        }
        if (!$isFilterTanggal) {
            $queryRingkasan->whereDate('created_at', today());
        }

        $totalOmsetOnline = (clone $queryRingkasan)->where('status', 'selesai')->sum('subtotal');
        $totalPesananCount = (clone $queryRingkasan)->count();

        // Ambil permohonan VOID Online yang butuh ACC Admin
        $permintaanVoidOnline = PesananOnline::where('status', 'menunggu_void')
            ->with(['pelanggan', 'diprosesOleh', 'dibatalkanOleh', 'details'])
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.pesanan-online.index', [
            'pesanans' => $pesanans,
            'statusDipilih' => $status,
            'cari' => $cari,
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'isFilterTanggal' => $isFilterTanggal,
            'totalOmsetOnline' => $totalOmsetOnline,
            'totalPesananCount' => $totalPesananCount,
            'totalOmsetOnlineHariIni' => $totalOmsetOnline,
            'totalPesananHariIni' => $totalPesananCount,
            'permintaanVoidOnline' => $permintaanVoidOnline,
        ]);
    }

    public function show(PesananOnline $pesanan)
    {
        $pesanan->load(['pelanggan', 'details.produk', 'diprosesOleh', 'dibatalkanOleh', 'shift.karyawan']);

        return view('admin.pesanan-online.show', [
            'pesanan' => $pesanan,
        ]);
    }

    public function pdf(PesananOnline $pesanan)
    {
        $pesanan->load(['pelanggan', 'details']);

        $tinggiKertas = 360 + ($pesanan->details->count() * 22) + ($pesanan->jenis_pengambilan === 'cod' ? 55 : 0);
        $pdf = Pdf::loadView('kasir.pesanan-online.struk-pdf', ['pesanan' => $pesanan])
            ->setPaper([0, 0, 226, max(420, $tinggiKertas)]);

        return $pdf->download('Struk-' . $pesanan->kode_pesanan . '.pdf');
    }

    public function batalkan(Request $request, PesananOnline $pesanan)
    {
        $request->validate([
            'alasan_pembatalan' => 'required|string|max:255',
        ]);

        if (in_array($pesanan->status, ['selesai', 'dibatalkan'])) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak bisa diubah.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $pesanan) {
            $pesanan->update([
                'status' => 'dibatalkan',
                'dibatalkan_oleh' => \Illuminate\Support\Facades\Auth::id(),
                'alasan_pembatalan' => '[Dibatalkan Admin: ' . \Illuminate\Support\Facades\Auth::user()->nama . '] ' . $request->alasan_pembatalan,
            ]);

            // Kembalikan seluruh stok roti ke etalase & catat mutasi pembatalan
            foreach ($pesanan->details as $item) {
                $produk = \App\Models\Produk::find($item->produk_id);
                if ($produk) {
                    $produk->increment('stok_cache', $item->qty);

                    \App\Models\MutasiStok::create([
                        'produk_id' => $produk->id,
                        'tanggal_operasional' => today(),
                        'waktu' => now(),
                        'tipe' => 'pembatalan',
                        'qty' => $item->qty,
                        'karyawan_id' => \Illuminate\Support\Facades\Auth::id(),
                        'shift_id' => $pesanan->shift_id,
                        'pesanan_online_id' => $pesanan->id,
                        'keterangan' => 'Dibatalkan Admin: ' . $pesanan->kode_pesanan,
                    ]);
                }
            }
        });

        return back()->with('sukses', "Pesanan online {$pesanan->kode_pesanan} berhasil DIBATALKAN. Roti telah dikembalikan ke etalase. Harap segera proses pengembalian dana (refund) ke pelanggan.");
    }

    public function konfirmasiRefund(Request $request, PesananOnline $pesanan)
    {
        if ($pesanan->status !== 'dibatalkan') {
            return back()->with('error', 'Hanya pesanan yang telah dibatalkan yang dapat dikonfirmasi pengembalian dananya.');
        }

        if ($pesanan->is_refund_selesai) {
            return back()->with('error', 'Pengembalian dana (refund) untuk pesanan ini sudah pernah dikonfirmasi sebelumnya.');
        }

        $request->validate([
            'catatan_refund' => 'nullable|string|max:255',
        ]);

        $adminNama = \Illuminate\Support\Facades\Auth::user()->nama ?? 'Admin';
        $waktuSekarang = now()->translatedFormat('d/m/Y H:i');
        $catatan = trim($request->catatan_refund ?? '');

        $infoTransfer = "Ditransfer oleh {$adminNama} pada {$waktuSekarang}";
        if ($catatan !== '') {
            $infoTransfer .= " ({$catatan})";
        }
        $tagRefund = "[REFUND_SELESAI: {$infoTransfer}]";

        $alasanLama = trim($pesanan->alasan_pembatalan ?? '');
        $alasanBaru = $alasanLama !== '' ? $alasanLama . ' | ' . $tagRefund : $tagRefund;

        $pesanan->update([
            'alasan_pembatalan' => $alasanBaru,
        ]);

        return back()->with('sukses', "Pengembalian dana (refund) sebesar Rp " . number_format($pesanan->total, 0, ',', '.') . " untuk pesanan {$pesanan->kode_pesanan} berhasil dikonfirmasi selesai. Layar status pelanggan telah diperbarui.");
    }
}