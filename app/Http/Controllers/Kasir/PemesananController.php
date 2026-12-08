<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::with(['produks' => function ($q) {
            $q->where('aktif', true);
        }])->orderBy('urutan_tampil')->get();

        $keranjang = Session::get('keranjang', []);
        $shift = $request->shift_aktif;

        return view('kasir.pemesanan', [
            'kategoris' => $kategoris,
            'keranjang' => $keranjang,
            'shift' => $shift,
        ]);
    }

    public function tambah(Produk $produk)
    {
        $keranjang = Session::get('keranjang', []);

        $qtySaatIni = $keranjang[$produk->id]['qty'] ?? 0;

        if ($qtySaatIni + 1 > $produk->stok_cache) {
            return response()->json([
                ...$this->ringkasan($keranjang),
                'error' => "Stok {$produk->nama} tidak mencukupi (sisa {$produk->stok_cache}).",
            ], 422);
        }

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['qty']++;
        } else {
            $keranjang[$produk->id] = [
                'nama' => $produk->nama,
                'harga' => (float) $produk->harga,
                'qty' => 1,
            ];
        }

        Session::put('keranjang', $keranjang);

        return response()->json($this->ringkasan($keranjang));
    }

    public function kurang(Produk $produk)
    {
        $keranjang = Session::get('keranjang', []);

        if (isset($keranjang[$produk->id])) {
            $keranjang[$produk->id]['qty']--;

            if ($keranjang[$produk->id]['qty'] <= 0) {
                unset($keranjang[$produk->id]);
            }
        }

        Session::put('keranjang', $keranjang);

        return response()->json($this->ringkasan($keranjang));
    }

    public function hapus(Produk $produk)
    {
        $keranjang = Session::get('keranjang', []);
        unset($keranjang[$produk->id]);
        Session::put('keranjang', $keranjang);

        return response()->json($this->ringkasan($keranjang));
    }

    // minta qris ke midtrans
    public function generateQris(Request $request)
    {
        $keranjang = Session::get('keranjang', []);

        if (empty($keranjang)) {
            return response()->json(['message' => 'Keranjang masih kosong.'], 422);
        }

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $orderId = 'QRIS-' . now()->format('YmdHis') . '-' . rand(100, 999);

        $serverKey = config('services.midtrans.server_key');
        $isProd = config('services.midtrans.is_production');
        $baseUrl = $isProd ? 'https://api.midtrans.com/v2' : 'https://api.sandbox.midtrans.com/v2';

        if (empty($serverKey)) {
            return response()->json(['message' => 'MIDTRANS_SERVER_KEY belum diisi di file .env'], 500);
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
                return response()->json([
                    'message' => 'Gagal meminta QRIS ke Midtrans: ' . ($response->json('status_message') ?? 'Periksa kunci API Anda.')
                ], 422);
            }

            $data = $response->json();
            $actions = $data['actions'] ?? [];
            $qrUrl = collect($actions)->firstWhere('name', 'generate-qr-code')['url'] ?? null;

            return response()->json([
                'order_id' => $orderId,
                'gross_amount' => $total,
                'qr_url' => $qrUrl,
                'qr_string' => $data['qr_string'] ?? '',
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Koneksi error: ' . $e->getMessage()], 500);
        }
    }

    // cek status pembayaran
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

            return response()->json([
                'status' => $status,
                'lunas' => $lunas,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'lunas' => false], 500);
        }
    }

    // checkout
    public function checkout(Request $request)
    {
        $keranjang = Session::get('keranjang', []);

        if (empty($keranjang)) {
            return response()->json(['message' => 'Keranjang kosong.'], 422);
        }

        $request->validate([
            'metode_bayar' => 'required|in:cash,qris',
            'uang_diterima' => 'nullable|numeric|min:0',
            'referensi_bayar' => 'nullable|string',
        ]);

        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        
        // validasi cash        
        if ($request->metode_bayar === 'cash' && (float) $request->uang_diterima < $total) {
            return response()->json(['message' => 'Uang diterima kurang dari total belanjaan.'], 422);
        }

        // security buat payments
        if ($request->metode_bayar === 'qris') {
            if (!$request->filled('referensi_bayar')) {
                return response()->json(['message' => 'Kode referensi Order ID QRIS tidak valid.'], 422);
            }

            $serverKey = config('services.midtrans.server_key');
            $isProd = config('services.midtrans.is_production');
            $baseUrl = $isProd ? 'https://api.midtrans.com/v2' : 'https://api.sandbox.midtrans.com/v2';

            try {
                // Panggil langsung API Midtrans dari server backend
                $verifikasiMidtrans = Http::withBasicAuth($serverKey, '')
                    ->withHeaders(['Accept' => 'application/json'])
                    ->get("{$baseUrl}/{$request->referensi_bayar}/status");

                if (!$verifikasiMidtrans->successful()) {
                    return response()->json([
                        'message' => 'Verifikasi keamanan gagal: Bukti pembayaran tidak ditemukan di Midtrans.'
                    ], 422);
                }

                $statusMidtrans = $verifikasiMidtrans->json('transaction_status');
                $nominalDibayar = (float) $verifikasiMidtrans->json('gross_amount');

                // SYARAT 1: Status transaksi di midtrans harus lunas ('settlement' atau 'capture')
                if (!in_array($statusMidtrans, ['settlement', 'capture'])) {
                    return response()->json([
                        'message' => "Pembayaran ditolak: Status di Midtrans belum lunas (Status: {$statusMidtrans})."
                    ], 422);
                }

                // SYARAT 2: Nominal yang masuk ke Midtrans harus SAMA/LEBIH dari total belanjaan
                if ($nominalDibayar < (float) $total) {
                    return response()->json([
                        'message' => 'Nominal yang dibayar ke Midtrans tidak sesuai dengan total belanjaan di keranjang.'
                    ], 422);
                }

                // SYARAT 3: cegah replay attack (Order ID ini belum pernah dipakai di transaksi sebelumnya)
                $pernahDipakai = Transaksi::where('referensi_bayar', $request->referensi_bayar)->exists();
                if ($pernahDipakai) {
                    return response()->json([
                        'message' => 'Pembayaran QRIS ini sudah pernah digunakan pada transaksi lain.'
                    ], 422);
                }

            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Gagal menghubungi server verifikasi Midtrans: ' . $e->getMessage()
                ], 500);
            }
        }
        // =========================================================================

        $shift = $request->shift_aktif;

        try {
            $transaksi = DB::transaction(function () use ($keranjang, $total, $shift, $request) {

                // Kunci dan cek stok fisik
                foreach ($keranjang as $produkId => $item) {
                    $produk = Produk::lockForUpdate()->find($produkId);

                    if (!$produk || $produk->stok_cache < $item['qty']) {
                        $sisaStok = $produk ? $produk->stok_cache : 0;
                        throw new \Exception("Stok {$item['nama']} tidak mencukupi. Sisa stok: {$sisaStok}.");
                    }
                }

                $noStruk = 'TRX-' . now()->format('Ymd') . '-' .
                    str_pad((string) (Transaksi::whereDate('tanggal_operasional', today())->count() + 1), 4, '0', STR_PAD_LEFT);

                $transaksi = Transaksi::create([
                    'no_struk' => $noStruk,
                    'shift_id' => $shift->id,
                    'karyawan_id' => Auth::id(),
                    'waktu' => now(),
                    'tanggal_operasional' => today(),
                    'total' => $total,
                    'uang_diterima' => $request->metode_bayar === 'cash' ? $request->uang_diterima : null,
                    'kembalian' => $request->metode_bayar === 'cash'
                        ? ((float) $request->uang_diterima - $total)
                        : null,
                    'metode_bayar' => $request->metode_bayar,
                    'status_bayar' => 'sukses',
                    'referensi_bayar' => $request->referensi_bayar ?? null,
                    'status' => 'normal',
                ]);

                foreach ($keranjang as $produkId => $item) {
                    $subtotal = $item['harga'] * $item['qty'];

                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id' => $produkId,
                        'nama_produk' => $item['nama'],
                        'harga_satuan' => $item['harga'],
                        'qty' => $item['qty'],
                        'subtotal' => $subtotal,
                    ]);

                    MutasiStok::create([
                        'produk_id' => $produkId,
                        'tanggal_operasional' => today(),
                        'waktu' => now(),
                        'tipe' => 'penjualan',
                        'qty' => -$item['qty'],
                        'karyawan_id' => Auth::id(),
                        'shift_id' => $shift->id,
                        'transaksi_id' => $transaksi->id,
                    ]);

                    Produk::where('id', $produkId)->decrement('stok_cache', $item['qty']);

                    Produk::find($produkId)->cekNotifikasiRestock();
                }

                return $transaksi;
            });
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        Session::forget('keranjang');

        return response()->json([
            'no_struk' => $transaksi->no_struk,
            'waktu' => $transaksi->waktu->format('d M Y, H:i'),
            'items' => $keranjang,
            'total' => $total,
            'metode_bayar' => $request->metode_bayar,
            'uang_diterima' => $request->uang_diterima,
            'kembalian' => $request->metode_bayar === 'cash'
                ? (float) $request->uang_diterima - $total
                : null,
        ]);
    }

    private function ringkasan(array $keranjang): array
    {
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return [
            'keranjang' => $keranjang,
            'total' => $total,
        ];
    }
}