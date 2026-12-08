<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasTransaksi;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', today()->format('Y-m'));

        try {
            $carbonBulan = Carbon::createFromFormat('Y-m', $bulan);
        } catch (\Exception $e) {
            $bulan = today()->format('Y-m');
            $carbonBulan = Carbon::createFromFormat('Y-m', $bulan);
        }

        $isBulanSekarang = ($bulan === today()->format('Y-m'));
        $akhirBulan = $carbonBulan->copy()->endOfMonth()->toDateString();

        // Saldo posisi kas sampai akhir bulan yang dipilih (closing balance)
        $saldo = $this->saldoPerSumber(null, $akhirBulan);
        $saldoTotal = $saldo['tunai'] + $saldo['rekening'];

        $totalMasuk = KasTransaksi::where('tanggal', '<=', $akhirBulan)->where('tipe', 'masuk')->sum('jumlah');
        $totalKeluar = KasTransaksi::where('tanggal', '<=', $akhirBulan)->where('tipe', 'keluar')->sum('jumlah');

        $riwayat = KasTransaksi::with('karyawan')
            ->whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$bulan])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $labelBulan = $carbonBulan->translatedFormat('F Y');

        return view('admin.kas.index', [
            'bulan' => $bulan,
            'labelBulan' => $labelBulan,
            'isBulanSekarang' => $isBulanSekarang,
            'saldo' => $saldo,
            'saldoTotal' => $saldoTotal,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'riwayat' => $riwayat,
            'totalMasukBulanIni' => $riwayat->where('tipe', 'masuk')->sum('jumlah'),
            'totalKeluarBulanIni' => $riwayat->where('tipe', 'keluar')->sum('jumlah'),
        ]);
    }

    public function create(Request $request)
    {
        $prefill = null;

        // datang dari tombol "Catat sebagai Setoran Kas" di detail shift
        if ($request->filled('shift_id')) {
            $shift = Shift::with('karyawan')->find($request->shift_id);

            if ($shift && $shift->status === 'selesai' && !$shift->kas_disetor) {
                // Tunai: hanya pendapatan bersih (isi laci dikurangi modal awal).
                // Modal tidak dicatat keluar saat diberikan ke kasir, jadi tidak
                // boleh dicatat masuk lagi saat kembali (uang yang sama, cuma pindah tempat).
                $tunai = max($shift->kas_akhir_fisik - $shift->modal_awal, 0);

                // QRIS: seluruh penjualan QRIS shift ini (offline + online), masuk ke rekening
                $qrisOffline = $shift->transaksis()
                    ->where('status', 'normal')
                    ->where('metode_bayar', 'qris')
                    ->sum('total');

                $qrisOnline = \App\Models\PesananOnline::where('shift_id', $shift->id)
                    ->where('status', 'selesai')
                    ->where('metode_bayar', 'qris')
                    ->sum('subtotal');

                $qris = $qrisOffline + $qrisOnline;

                $prefill = [
                    'shift_id' => $shift->id,
                    'tanggal' => $shift->tanggal_operasional->format('Y-m-d'),
                    'nama_kasir' => $shift->karyawan->nama,
                    'jam' => $shift->jam_mulai->format('H:i') . '-' . $shift->jam_selesai->format('H:i'),
                    'keterangan' => 'Setoran shift ' . $shift->karyawan->nama .
                        ' (' . $shift->jam_mulai->format('H:i') . '-' . $shift->jam_selesai->format('H:i') . ')',
                    'jumlah_tunai' => $tunai,
                    'jumlah_qris' => $qris,
                ];
            }
        }

        return view('admin.kas.create', [
            'prefill' => $prefill,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'tipe' => 'required|in:masuk,keluar',
            'sumber' => 'required|in:tunai,rekening',
            'kategori' => 'required|string|max:50',
            'keterangan' => 'required|string|max:255',
            'nama_barang' => 'nullable|string|max:100',
            'satuan' => 'nullable|string|max:30',
            'qty' => 'nullable|numeric|min:0',
            'jumlah' => 'required|numeric|min:1',
            'bukti' => $request->tipe === 'keluar'
                ? 'required|image|max:2048'
                : 'nullable|image|max:2048',
        ], [
            'bukti.required' => 'Bukti foto wajib diunggah untuk pengeluaran.',
        ]);

        $buktiUrl = null;
        if ($request->hasFile('bukti')) {
            $buktiUrl = Storage::url($request->file('bukti')->store('kas', 'public'));
        }

        KasTransaksi::create([
            'tanggal' => $request->tanggal,
            'tipe' => $request->tipe,
            'sumber' => $request->sumber,
            'kategori' => $request->kategori,
            'keterangan' => $request->keterangan,
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'qty' => $request->qty,
            'jumlah' => $request->jumlah,
            'bukti_url' => $buktiUrl,
            'karyawan_id' => Auth::id(),
        ]);

        return redirect()->route('admin.kas.index')->with('sukses', 'Transaksi kas berhasil dicatat.');
    }

    /**
     * Setoran satu shift: membuat sampai dua catatan sekaligus,
     * satu untuk tunai (brankas) dan satu untuk QRIS (rekening).
     */
    public function storeSetoran(Request $request)
    {
        $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'keterangan' => 'required|string|max:200',
            'jumlah_tunai' => 'required|numeric|min:0',
            'jumlah_qris' => 'required|numeric|min:0',
        ]);

        $shift = Shift::findOrFail($request->shift_id);

        // cegah dobel catat (misalnya form disubmit dua kali)
        if ($shift->status !== 'selesai' || $shift->kas_disetor) {
            return redirect()->route('admin.kas.index')
                ->withErrors(['umum' => 'Shift ini belum selesai atau setorannya sudah pernah dicatat.']);
        }

        if ((float) $request->jumlah_tunai <= 0 && (float) $request->jumlah_qris <= 0) {
            return back()->withInput()
                ->withErrors(['jumlah_tunai' => 'Isi minimal salah satu jumlah setoran (tunai atau QRIS).']);
        }

        DB::transaction(function () use ($request, $shift) {
            if ($request->jumlah_tunai > 0) {
                KasTransaksi::create([
                    'tanggal' => $request->tanggal,
                    'tipe' => 'masuk',
                    'sumber' => 'tunai',
                    'kategori' => 'setoran_shift',
                    'keterangan' => $request->keterangan . ' - tunai',
                    'jumlah' => $request->jumlah_tunai,
                    'karyawan_id' => Auth::id(),
                    'shift_id' => $shift->id,
                ]);
            }

            if ($request->jumlah_qris > 0) {
                KasTransaksi::create([
                    'tanggal' => $request->tanggal,
                    'tipe' => 'masuk',
                    'sumber' => 'rekening',
                    'kategori' => 'setoran_shift',
                    'keterangan' => $request->keterangan . ' - QRIS',
                    'jumlah' => $request->jumlah_qris,
                    'karyawan_id' => Auth::id(),
                    'shift_id' => $shift->id,
                ]);
            }

            $shift->update(['kas_disetor' => true]);
        });

        return redirect()->route('admin.kas.index')->with('sukses', 'Setoran shift berhasil dicatat.');
    }

    /**
     * Kas harian: saldo awal (warisan hari-hari sebelumnya), pergerakan hari itu,
     * dan saldo akhir, dirinci per sumber. Semua dihitung ulang dari kas_transaksis.
     */
    public function harian(Request $request)
    {
        $tanggal = Carbon::parse($request->query('tanggal', today()->format('Y-m-d')));

        // tanggal masa depan tidak bermakna, tarik balik ke hari ini
        if ($tanggal->isFuture()) {
            $tanggal = today();
        }

        $tanggalStr = $tanggal->format('Y-m-d');

        $saldoAwal = $this->saldoPerSumber($tanggalStr);

        $transaksiHariIni = KasTransaksi::with('karyawan')
            ->where('tanggal', $tanggalStr)
            ->orderBy('id')
            ->get();

        $perSumber = [];
        foreach (['tunai', 'rekening'] as $s) {
            $masuk = $transaksiHariIni->where('sumber', $s)->where('tipe', 'masuk')->sum('jumlah');
            $keluar = $transaksiHariIni->where('sumber', $s)->where('tipe', 'keluar')->sum('jumlah');

            $perSumber[$s] = [
                'awal' => $saldoAwal[$s],
                'masuk' => $masuk,
                'keluar' => $keluar,
                'akhir' => $saldoAwal[$s] + $masuk - $keluar,
            ];
        }

        $masukHariIni = $transaksiHariIni->where('tipe', 'masuk')->sum('jumlah');
        $keluarHariIni = $transaksiHariIni->where('tipe', 'keluar')->sum('jumlah');
        $saldoAwalTotal = $saldoAwal['tunai'] + $saldoAwal['rekening'];

        return view('admin.kas.harian', [
            'tanggal' => $tanggal,
            'saldoAwal' => $saldoAwalTotal,
            'transaksiHariIni' => $transaksiHariIni,
            'masukHariIni' => $masukHariIni,
            'keluarHariIni' => $keluarHariIni,
            'saldoAkhir' => $saldoAwalTotal + $masukHariIni - $keluarHariIni,
            'perSumber' => $perSumber,
        ]);
    }

    /**
     * Saldo per sumber (tunai / rekening).
     * - Jika $sebelumTanggal diisi: hanya transaksi SEBELUM tanggal itu (< $sebelumTanggal).
     * - Jika $sampaiTanggal diisi: hanya transaksi SAMPAI DENGAN tanggal itu (<= $sampaiTanggal).
     */
    private function saldoPerSumber(?string $sebelumTanggal = null, ?string $sampaiTanggal = null): array
    {
        $query = KasTransaksi::query();

        if ($sebelumTanggal) {
            $query->where('tanggal', '<', $sebelumTanggal);
        }

        if ($sampaiTanggal) {
            $query->where('tanggal', '<=', $sampaiTanggal);
        }

        $rows = $query
            ->selectRaw("sumber, SUM(CASE WHEN tipe = 'masuk' THEN jumlah ELSE -jumlah END) as saldo")
            ->groupBy('sumber')
            ->pluck('saldo', 'sumber');

        return [
            'tunai' => (float) ($rows['tunai'] ?? 0),
            'rekening' => (float) ($rows['rekening'] ?? 0),
        ];
    }
}