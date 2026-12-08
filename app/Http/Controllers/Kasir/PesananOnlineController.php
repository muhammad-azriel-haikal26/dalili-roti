<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\PesananOnline;
use App\Models\Produk;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananOnlineController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $query = PesananOnline::with(['pelanggan', 'details']);

        if ($status === 'siap') {
            $query->whereIn('status', ['siap_diambil', 'dikirim']);
        } elseif ($status === 'selesai') {
            $query->where('status', 'selesai')->whereDate('updated_at', today());
        } elseif ($status !== 'semua') {
            $query->where('status', $status);
        }

        if ($status === 'selesai') {
            $query->orderByDesc('updated_at');
        } else {
            $query->orderByDesc('created_at');
        }

        $pesanans = $query->paginate(15)->appends($request->query());

        // Hitung badge angka untuk tiap status
        $jumlahMenunggu = PesananOnline::where('status', 'menunggu')->count();
        $jumlahDiproses = PesananOnline::where('status', 'diproses')->count();
        $jumlahSiap     = PesananOnline::whereIn('status', ['siap_diambil', 'dikirim'])->count();
        $jumlahSelesai  = PesananOnline::where('status', 'selesai')->whereDate('updated_at', today())->count();
        $jumlahVoid     = PesananOnline::where('status', 'menunggu_void')->count();

        return view('kasir.pesanan-online.index', [
            'pesanans' => $pesanans,
            'statusAktif' => $status,
            'jumlahMenunggu' => $jumlahMenunggu,
            'jumlahDiproses' => $jumlahDiproses,
            'jumlahSiap'     => $jumlahSiap,
            'jumlahSelesai'  => $jumlahSelesai,
            'jumlahVoid'     => $jumlahVoid,
            'shift' => $request->shift_aktif,
        ]);
    }

    // Endpoint AJAX Polling: Cek Pesanan Online Masuk Realtime & Permintaan Pembatalan (VOID)
    public function cekBaru()
    {
        $jumlahMenunggu = PesananOnline::where('status', 'menunggu')->count();
        $pesananTerbaru = PesananOnline::where('status', 'menunggu')
            ->with('pelanggan')
            ->latest('id')
            ->first();

        $jumlahMenungguVoid = PesananOnline::where('status', 'menunggu_void')->count();
        $voidTerbaru = PesananOnline::where('status', 'menunggu_void')
            ->with('pelanggan')
            ->latest('updated_at')
            ->first();

        return response()->json([
            'jumlah_menunggu' => $jumlahMenunggu,
            'terbaru' => $pesananTerbaru ? [
                'id' => $pesananTerbaru->id,
                'kode_pesanan' => $pesananTerbaru->kode_pesanan,
                'nama_pelanggan' => $pesananTerbaru->pelanggan->nama ?? 'Pelanggan',
                'total' => (float) $pesananTerbaru->total,
                'total_format' => number_format($pesananTerbaru->total, 0, ',', '.'),
                'jenis_pengambilan' => $pesananTerbaru->jenis_pengambilan === 'cod' ? 'Diantar Kurir (COD)' : 'Ambil di Toko',
                'url_detail' => route('kasir.pesanan-online.show', $pesananTerbaru->id),
            ] : null,
            'jumlah_menunggu_void' => $jumlahMenungguVoid,
            'void_terbaru' => $voidTerbaru ? [
                'id' => $voidTerbaru->id,
                'kode_pesanan' => $voidTerbaru->kode_pesanan,
                'nama_pelanggan' => $voidTerbaru->pelanggan->nama ?? 'Pelanggan',
                'alasan' => $voidTerbaru->alasan_pembatalan ?? 'Tidak ada alasan',
                'total_format' => number_format($voidTerbaru->total, 0, ',', '.'),
                'url_detail' => route('kasir.pesanan-online.show', $voidTerbaru->id),
            ] : null,
        ]);
    }

    public function show(Request $request, PesananOnline $pesanan)
    {
        $pesanan->load(['pelanggan', 'details.produk', 'diprosesOleh', 'dibatalkanOleh']);

        return view('kasir.pesanan-online.show', [
            'pesanan' => $pesanan,
            'shift' => $request->shift_aktif,
        ]);
    }

    public function pdf(Request $request, PesananOnline $pesanan)
    {
        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Struk box tidak dapat dicetak untuk pesanan yang telah dibatalkan.');
        }

        $pesanan->load(['pelanggan', 'details']);

        $tinggiKertas = 360 + ($pesanan->details->count() * 22) + ($pesanan->jenis_pengambilan === 'cod' ? 55 : 0);
        $pdf = Pdf::loadView('kasir.pesanan-online.struk-pdf', ['pesanan' => $pesanan])
            ->setPaper([0, 0, 226, max(420, $tinggiKertas)]);

        return $pdf->download($pesanan->kode_pesanan . '-struk.pdf');
    }

    // Aksi Kasir Klik "Proses" (Mulai Menyiapkan Roti)
    public function proses(Request $request, PesananOnline $pesanan)
    {
        $shift = $request->shift_aktif;

        try {
            DB::transaction(function () use ($pesanan, $shift) {
                // Kunci baris agar tidak dieksekusi ganda (Atomic Lock)
                $pesananKunci = PesananOnline::lockForUpdate()->find($pesanan->id);

                if ($pesananKunci->status !== 'menunggu') {
                    throw new \Exception('Pesanan ini sudah tidak dalam status menunggu.');
                }

                // khusus metode cash: Stok etalase baru dipotong di titik ini!
                if ($pesananKunci->metode_bayar === 'cash') {
                    foreach ($pesananKunci->details as $item) {
                        $produk = Produk::lockForUpdate()->find($item->produk_id);

                        if (!$produk || $produk->stok_cache < $item->qty) {
                            $nama = $produk ? $produk->nama : $item->nama_produk;
                            $sisa = $produk ? $produk->stok_cache : 0;
                            throw new \Exception("Stok tidak mencukupi untuk '{$nama}'. Sisa di etalase: {$sisa}, dipesan: {$item->qty}.");
                        }

                        // Potong stok etalase
                        $produk->decrement('stok_cache', $item->qty);

                        // Catat mutasi stok
                        MutasiStok::create([
                            'produk_id' => $produk->id,
                            'tanggal_operasional' => today(),
                            'waktu' => now(),
                            'tipe' => 'penjualan_online',
                            'qty' => -$item->qty,
                            'karyawan_id' => Auth::id(),
                            'shift_id' => $shift->id,
                            'pesanan_online_id' => $pesananKunci->id,
                            'keterangan' => "Pesanan Cash {$pesananKunci->kode_pesanan} diproses kasir",
                        ]);

                        $produk->cekNotifikasiRestock();
                    }
                }

                $pesananKunci->update([
                    'status' => 'diproses',
                    'diproses_oleh' => Auth::id(),
                    'shift_id' => $shift->id,
                    'waktu_diproses' => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('sukses', "Pesanan {$pesanan->kode_pesanan} berhasil diproses. Silakan siapkan rotinya!");
    }

    // [BARU]: Aksi Kasir Klik "Siap Diambil" (Ambil Sendiri) atau "Kirim Pesanan" (COD)
    public function siap(Request $request, PesananOnline $pesanan)
    {
        if ($pesanan->status !== 'diproses') {
            return back()->with('error', 'Pesanan harus dalam status sedang disiapkan terlebih dahulu.');
        }

        if ($pesanan->jenis_pengambilan === 'ambil_sendiri') {
            $pesanan->update([
                'status' => 'siap_diambil',
            ]);
            $pesan = "Pesanan {$pesanan->kode_pesanan} telah ditandai SIAP DIAMBIL. Pelanggan dapat mengambil roti di toko.";
        } else {
            $pesanan->update([
                'status' => 'dikirim',
            ]);
            $pesan = "Pesanan {$pesanan->kode_pesanan} telah ditandai SEDANG DIKIRIM oleh kurir ke alamat tujuan.";
        }

        return back()->with('sukses', $pesan);
    }

    // Aksi Kasir Klik "Selesai & Lunas" (Roti Diambil / COD Disetor)
    public function selesai(Request $request, PesananOnline $pesanan)
    {
        $shift = $request->shift_aktif;

        // Boleh diselesaikan jika status sudah diproses, siap_diambil, atau dikirim
        if (!in_array($pesanan->status, ['diproses', 'siap_diambil', 'dikirim'])) {
            return back()->with('error', 'Pesanan harus sudah disiapkan atau dikirim sebelum diselesaikan.');
        }

        $pesanan->update([
            'status' => 'selesai',
            'status_bayar' => 'sukses',
            'shift_id' => $shift->id, 
            'waktu_selesai' => now(),
        ]);

        // mutasi stok terhubung ke shift yang menyelesaikan pesanan
        MutasiStok::where('pesanan_online_id', $pesanan->id)
            ->whereNull('shift_id')
            ->update([
                'shift_id' => $shift->id,
                'karyawan_id' => Auth::id(),
            ]);

        $pesan = $pesanan->metode_bayar === 'cash'
            ? "Pesanan {$pesanan->kode_pesanan} telah SELESAI & LUNAS. Uang tunai masuk ke kas shift Anda!"
            : "Pesanan {$pesanan->kode_pesanan} telah SELESAI. Pembayaran QRIS telah terverifikasi dan tercatat pada laporan shift Anda.";

        return back()->with('sukses', $pesan);
    }

    // Aksi Kasir Mengajukan Pembatalan (VOID) Pesanan Online ke Admin
    public function batalkan(Request $request, PesananOnline $pesanan)
    {
        $shift = $request->shift_aktif;

        $request->validate([
            'alasan_pembatalan' => 'required|string|max:255',
        ]);

        if (in_array($pesanan->status, ['selesai', 'dibatalkan', 'menunggu_void'])) {
            return back()->with('error', 'Pesanan yang sudah selesai, dibatalkan, atau sedang menunggu persetujuan void tidak dapat diubah.');
        }

        try {
            DB::transaction(function () use ($request, $pesanan, $shift) {
                $pesananKunci = PesananOnline::lockForUpdate()->find($pesanan->id);

                $pesananKunci->update([
                    'status_sebelum_void' => $pesananKunci->status,
                    'status' => 'menunggu_void',
                    'dibatalkan_oleh' => Auth::id(),
                    'alasan_pembatalan' => $request->alasan_pembatalan,
                    'shift_id' => $shift->id ?? $pesananKunci->shift_id,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('sukses', "Permintaan pembatalan (VOID) untuk pesanan {$pesanan->kode_pesanan} berhasil diajukan. Menunggu persetujuan (ACC) dari Admin.");
    }
}