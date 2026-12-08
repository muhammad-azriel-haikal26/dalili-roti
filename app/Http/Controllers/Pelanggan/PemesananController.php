<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\PesananOnline;
use App\Models\PesananOnlineDetail;
use App\Models\Pengaturan;
use App\Models\MutasiStok;
use App\Models\BukaToko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;

class PemesananController extends Controller
{
    // 1. Halaman Beranda (Landing Page)
    public function welcome()
    {
        // Tampilkan 4 menu paling laku/diminati berdasarkan total akumulasi penjualan
        // Tidak dibatasi stok_cache > 0 agar selalu tampil sebagai etalase produk favorit
        $produkTerlaris = Produk::where('aktif', true)
            ->with(['kategori'])
            ->withCount([
                'transaksiDetails as total_terjual_offline' => function ($query) {
                    $query->select(DB::raw('coalesce(sum(qty), 0)'));
                },
                'pesananOnlineDetails as total_terjual_online' => function ($query) {
                    $query->select(DB::raw('coalesce(sum(qty), 0)'));
                }
            ])
            ->get()
            ->sortByDesc(function ($p) {
                return ($p->total_terjual_offline ?? 0) + ($p->total_terjual_online ?? 0);
            })
            ->take(4)
            ->values();

        return view('welcome', compact('produkTerlaris'));
    }

    // 2. Halaman Katalog & Keranjang Interaktif
    public function katalog(Request $request)
    {
        $statusToko = BukaToko::statusHariIni();
        $isTokoBuka = ($statusToko === 'buka');

        $kategoris = Kategori::all();
        $produks = Produk::where('aktif', true)->with('kategori')->orderBy('nama')->get();
        $keranjang = Session::get('keranjang_online', []);

        return view('pelanggan.katalog', compact('produks', 'kategoris', 'keranjang', 'isTokoBuka', 'statusToko'));
    }

    // 3. API Tambah Roti ke Keranjang (AJAX)
    public function tambahKeranjang(Produk $produk)
    {
        $statusToko = BukaToko::statusHariIni();
        if ($statusToko === 'belum_buka') {
            return response()->json(['message' => 'Toko belum dibuka. Pemesanan online akan dibuka setelah operasional toko dimulai.'], 422);
        }
        if ($statusToko === 'tutup') {
            return response()->json(['message' => 'Toko sedang tutup. Pemesanan dibuka kembali besok.'], 422);
        }

        $keranjang = Session::get('keranjang_online', []);

        $qtySaatIni = $keranjang[$produk->id]['qty'] ?? 0;

        if ($qtySaatIni + 1 > $produk->stok_cache) {
            return response()->json(['message' => "Stok '{$produk->nama}' tersisa {$produk->stok_cache} buah."], 422);
        }

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['qty']++;
        } else {
            $keranjang[$produk->id] = [
                'produk_id' => $produk->id,
                'nama' => $produk->nama,
                'harga' => (float) $produk->harga,
                'qty' => 1,
                'foto_url' => $produk->foto_url,
            ];
        }

        Session::put('keranjang_online', $keranjang);

        return response()->json($this->ringkasanKeranjang($keranjang));
    }

    // 4. API Kurang Roti dari Keranjang (AJAX)
    public function kurangKeranjang(Produk $produk)
    {
        $keranjang = Session::get('keranjang_online', []);

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['qty']--;

            if ($keranjang[$produk->id]['qty'] <= 0) {
                unset($keranjang[$produk->id]);
            }
        }

        Session::put('keranjang_online', $keranjang);

        return response()->json($this->ringkasanKeranjang($keranjang));
    }

    // 5. API Hapus Roti dari Keranjang (Tombol Silang)
    public function hapusKeranjang(Produk $produk)
    {
        $keranjang = Session::get('keranjang_online', []);
        unset($keranjang[$produk->id]);
        Session::put('keranjang_online', $keranjang);

        return response()->json($this->ringkasanKeranjang($keranjang));
    }

    // 6. Halaman Form Checkout (Wajib Login Pelanggan)
    public function checkout()
    {
        if (!BukaToko::isBuka()) {
            return redirect()->route('pelanggan.katalog')->with('error', 'Operasional toko saat ini sedang tidak dibuka.');
        }

        $keranjang = Session::get('keranjang_online', []);

        if (empty($keranjang)) {
            return redirect()->route('pelanggan.katalog')->with('error', 'Keranjang Anda masih kosong. Silakan pilih roti terlebih dahulu.');
        }

        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();
        $ongkirFlat = (float) Pengaturan::ambil('ongkir_flat', 7000);

        $subtotal = 0;
        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        return view('pelanggan.checkout', compact('keranjang', 'pelanggan', 'subtotal', 'ongkirFlat'));
    }

    // 7. Generate QRIS Online via Midtrans (AJAX)
    public function generateQris(Request $request)
    {
        if (!BukaToko::isBuka()) {
            return response()->json(['message' => 'Operasional toko saat ini sedang tidak dibuka.'], 422);
        }

        $keranjang = Session::get('keranjang_online', []);

        if (empty($keranjang)) {
            return response()->json(['message' => 'Keranjang kosong.'], 422);
        }

        $request->validate([
            'jenis_pengambilan' => 'required|in:ambil_sendiri,cod',
        ]);

        $subtotal = 0;
        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        $ongkir = $request->jenis_pengambilan === 'cod' ? (float) Pengaturan::ambil('ongkir_flat', 7000) : 0;
        $total = $subtotal + $ongkir;

        $orderId = 'PO-QRIS-' . now()->format('YmdHis') . '-' . rand(100, 999);

        $serverKey = config('services.midtrans.server_key');
        $isProd = config('services.midtrans.is_production');
        $baseUrl = $isProd ? 'https://api.midtrans.com/v2' : 'https://api.sandbox.midtrans.com/v2';

        if (empty($serverKey)) {
            return response()->json(['message' => 'Kunci API Midtrans belum dikonfigurasi.'], 500);
        }

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->withHeaders(['Accept' => 'application/json', 'Content-Type' => 'application/json'])
                ->post("{$baseUrl}/charge", [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => (int) $total,
                    ],
                    'qris' => [
                        'acquirer' => 'gopay',
                    ],
                ]);

            if ($response->failed()) {
                return response()->json(['message' => 'Gagal meminta QRIS ke Midtrans: ' . ($response->json('status_message') ?? 'Error')], 422);
            }

            $data = $response->json();
            $actions = $data['actions'] ?? [];
            $qrUrl = collect($actions)->firstWhere('name', 'generate-qr-code')['url'] ?? null;
            // URL v2/v4 yang diterima oleh Midtrans Simulator tanpa error "unparsable"
            $qrSimUrl = collect($actions)->firstWhere('name', 'generate-qr-code-v2')['url'] ?? $qrUrl;

            return response()->json([
                'order_id' => $orderId,
                'gross_amount' => $total,
                'qr_url' => $qrUrl,
                'qr_sim_url' => $qrSimUrl,
                'qr_string' => $data['qr_string'] ?? '',
                'is_sandbox' => !$isProd,
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Koneksi Midtrans gagal: ' . $e->getMessage()], 500);
        }
    }

    // 8. Cek Status Polling QRIS Online (AJAX)
    public function cekStatusQris($orderId)
    {
        $serverKey = config('services.midtrans.server_key');
        $isProd = config('services.midtrans.is_production');
        $baseUrl = $isProd ? 'https://api.midtrans.com/v2' : 'https://api.sandbox.midtrans.com/v2';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->withHeaders(['Accept' => 'application/json'])
                ->get("{$baseUrl}/{$orderId}/status");

            $status = $response->json('transaction_status');
            $lunas = in_array($status, ['settlement', 'capture']);

            return response()->json(['status' => $status, 'lunas' => $lunas]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'lunas' => false], 500);
        }
    }

    // 9. Simpan Pesanan Online (Final Checkout)
    public function prosesCheckout(Request $request)
    {
        $keranjang = Session::get('keranjang_online', []);

        if (empty($keranjang)) {
            return response()->json(['message' => 'Keranjang kosong.'], 422);
        }

        $request->validate([
            'jenis_pengambilan' => 'required|in:ambil_sendiri,cod',
            'metode_bayar' => 'required|in:qris',
            'no_hp' => 'required|string|max:20',
            'alamat_pengiriman' => 'nullable|string|max:500',
            'referensi_bayar' => 'required|string',
        ], [
            'metode_bayar.in' => 'Pemesanan online hanya menerima metode pembayaran resmi via QRIS.',
            'referensi_bayar.required' => 'Referensi pembayaran QRIS tidak valid.',
        ]);

        if ($request->jenis_pengambilan === 'cod' && empty(trim($request->alamat_pengiriman))) {
            return response()->json(['message' => 'Alamat pengiriman wajib diisi untuk layanan pengantaran kurir.'], 422);
        }

        $subtotal = 0;
        foreach ($keranjang as $item) {
            $subtotal += $item['harga'] * $item['qty'];
        }

        $ongkir = $request->jenis_pengambilan === 'cod' ? (float) Pengaturan::ambil('ongkir_flat', 7000) : 0;
        $total = $subtotal + $ongkir;

        // VERIFIKASI KEAMANAN SERVER-TO-SERVER JIKA METODE QRIS
        if ($request->metode_bayar === 'qris') {
            if (!$request->filled('referensi_bayar')) {
                return response()->json(['message' => 'Referensi Order ID QRIS tidak valid.'], 422);
            }

            $serverKey = config('services.midtrans.server_key');
            $isProd = config('services.midtrans.is_production');
            $baseUrl = $isProd ? 'https://api.midtrans.com/v2' : 'https://api.sandbox.midtrans.com/v2';

            try {
                $verif = Http::withBasicAuth($serverKey, '')
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get("{$baseUrl}/{$request->referensi_bayar}/status");

                $lunas = $verif->successful() && in_array($verif->json('transaction_status'), ['settlement', 'capture']);

                // Dukungan Simulasi Sandbox / Pengujian Demo Lokal (Hanya saat is_production = false)
                if (!$lunas && !$isProd && $request->boolean('simulasi_sandbox')) {
                    $lunas = true;
                }

                if (!$lunas) {
                    return response()->json(['message' => 'Pembayaran belum terkonfirmasi oleh Midtrans.'], 422);
                }

                if ($verif->successful() && (float) $verif->json('gross_amount') < $total && !$request->boolean('simulasi_sandbox')) {
                    return response()->json(['message' => 'Nominal pembayaran tidak sesuai total belanjaan.'], 422);
                }
            } catch (\Exception $e) {
                if (!$isProd && $request->boolean('simulasi_sandbox')) {
                    // Izinkan simulasi demo lokal jika Midtrans offline
                } else {
                    return response()->json(['message' => 'Verifikasi Midtrans gagal: ' . $e->getMessage()], 500);
                }
            }
        }

        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();

        // Jika nomor HP pelanggan belum tersimpan (misal daftar via Google), simpan sekarang
        if (!empty($request->no_hp)) {
            $pelanggan->update(['no_hp' => trim($request->no_hp)]);
        }

        // simpan ke database secara transaksional
        try {
            $pesanan = DB::transaction(function () use ($request, $keranjang, $subtotal, $ongkir, $total, $pelanggan) {
                $kodePesanan = 'PO-' . now()->format('Ymd') . '-' . rand(1000, 9999);

                $statusBayar = $request->metode_bayar === 'qris' ? 'sukses' : 'belum_bayar';

                $pesanan = PesananOnline::create([
                    'kode_pesanan' => $kodePesanan,
                    'pelanggan_id' => $pelanggan->id,
                    'jenis_pengambilan' => $request->jenis_pengambilan,
                    'metode_bayar' => $request->metode_bayar,
                    'status' => 'menunggu',
                    'status_bayar' => $statusBayar,
                    'subtotal' => $subtotal,
                    'ongkir' => $ongkir,
                    'total' => $total,
                    'alamat_pengiriman' => $request->jenis_pengambilan === 'cod' ? $request->alamat_pengiriman : null,
                    'referensi_bayar' => $request->referensi_bayar,
                ]);

                foreach ($keranjang as $item) {
                    PesananOnlineDetail::create([
                        'pesanan_online_id' => $pesanan->id,
                        'produk_id' => $item['produk_id'],
                        'nama_produk' => $item['nama'],
                        'harga_satuan' => $item['harga'],
                        'qty' => $item['qty'],
                        'subtotal' => $item['harga'] * $item['qty'],
                    ]);

                    // JIKA QRIS: Stok LANGSUNG dipotong detik ini!
                    if ($request->metode_bayar === 'qris') {
                        $produk = Produk::find($item['produk_id']);
                        if ($produk) {
                            $produk->decrement('stok_cache', $item['qty']);

                            MutasiStok::create([
                                'produk_id' => $produk->id,
                                'tanggal_operasional' => today(),
                                'waktu' => now(),
                                'tipe' => 'penjualan_online',
                                'qty' => -$item['qty'],
                                'karyawan_id' => null, // Pembayaran otomatis oleh sistem
                                'pesanan_online_id' => $pesanan->id,
                                'keterangan' => "QRIS Lunas: {$pesanan->kode_pesanan}",
                            ]);

                            $produk->cekNotifikasiRestock();
                        }
                    }
                }

                return $pesanan;
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }

        Session::forget('keranjang_online');

        return response()->json([
            'sukses' => true,
            'redirect_url' => route('pelanggan.pesanan.show', $pesanan->id),
        ]);
    }

    // 10. Riwayat Pesanan Saya
    public function pesananIndex()
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();
        if (!$pelanggan) {
            return redirect()->route('login')->withErrors(['identitas' => 'Silakan masuk dengan akun pelanggan terlebih dahulu.']);
        }
        $pesanans = \App\Models\PesananOnline::where('pelanggan_id', $pelanggan->id)
            ->orderByDesc('created_at')
            ->paginate(10)
            ->appends(request()->query());
        return view('pelanggan.pesanan.index', compact('pesanans'));
    }

    // 11. Detail & Timeline Pesanan (Anti-IDOR)
     public function pesananShow(\App\Models\PesananOnline $pesanan)
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();
        if (!$pelanggan || $pesanan->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Anda tidak memiliki hak akses melihat pesanan ini.');
        }
        $pesanan->load('details');
        return view('pelanggan.pesanan.show', compact('pesanan'));
    }

    // Unduh Invoice PDF Struk Pesanan
    public function pesananPdf(PesananOnline $pesanan)
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();
        if (!$pelanggan || $pesanan->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Anda tidak memiliki hak akses mengunduh invoice ini.');
        }

        if ($pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Struk invoice tidak dapat diunduh karena transaksi pesanan telah dibatalkan.');
        }

        $pesanan->load(['pelanggan', 'details']);

        $tinggiKertas = 360 + ($pesanan->details->count() * 22) + ($pesanan->jenis_pengambilan === 'cod' ? 55 : 0);
        $pdf = Pdf::loadView('kasir.pesanan-online.struk-pdf', ['pesanan' => $pesanan])
            ->setPaper([0, 0, 226, max(420, $tinggiKertas)]);

        return $pdf->download('Invoice-' . $pesanan->kode_pesanan . '.pdf');
    }

    // 12. Pelanggan Mengajukan Pembatalan (VOID) Pesanan Online
    public function ajukanBatal(Request $request, PesananOnline $pesanan)
    {
        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('pelanggan')->user();
        if (!$pelanggan || $pesanan->pelanggan_id !== $pelanggan->id) {
            abort(403, 'Anda tidak memiliki hak akses membatalkan pesanan ini.');
        }

        $request->validate([
            'alasan_pembatalan' => 'required|string|max:255',
        ], [
            'alasan_pembatalan.required' => 'Mohon sertakan alasan pembatalan pesanan Anda.',
        ]);

        if (!in_array($pesanan->status, ['menunggu', 'diproses'])) {
            return back()->with('error', 'Pesanan yang sudah siap diambil, sedang dikirim, atau selesai tidak dapat dibatalkan.');
        }

        if ($pesanan->status === 'menunggu_void' || $pesanan->status === 'dibatalkan') {
            return back()->with('error', 'Pesanan ini sudah dalam proses pembatalan atau telah dibatalkan.');
        }

        try {
            DB::transaction(function () use ($request, $pesanan) {
                $pesananKunci = PesananOnline::lockForUpdate()->find($pesanan->id);
                $pesananKunci->update([
                    'status_sebelum_void' => $pesananKunci->status,
                    'status' => 'menunggu_void',
                    'alasan_pembatalan' => '[Diajukan Pembeli] ' . $request->alasan_pembatalan,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses pembatalan: ' . $e->getMessage());
        }

        return back()->with('sukses', 'Permintaan pembatalan pesanan berhasil diajukan. Mohon menunggu konfirmasi dan persetujuan dari pihak toko.');
    }

    // Helper ringkasan keranjang
    private function ringkasanKeranjang(array $keranjang): array
    {
        $totalItem = 0;
        $totalHarga = 0;

        foreach ($keranjang as $item) {
            $totalItem += $item['qty'];
            $totalHarga += $item['harga'] * $item['qty'];
        }

        return [
            'items' => array_values($keranjang),
            'total_item' => $totalItem,
            'total_harga' => $totalHarga,
        ];
    }
}