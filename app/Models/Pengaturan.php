<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    public const DEFAULT_NAMA = 'Roti Dalili';
    public const DEFAULT_ALAMAT = 'Jl. H. Montong No.9 9, RT.9/RW.3, Ciganjur, Kec. Jagakarsa, Kota Jakarta Selatan, DKI Jakarta 12630';
    public const DEFAULT_ONGKIR = 7000;
    public const DEFAULT_WA = '6281234567890';

    protected $fillable = [
        'kunci',
        'nilai',
        'keterangan',
    ];

    /**
     * Helper statis agar mudah dipanggil di mana saja: Pengaturan::ambil('ongkir_flat', 7000)
     */
    public static function ambil(string $kunci, $default = null)
    {
        $setting = static::where('kunci', $kunci)->first();

        if ($setting && $setting->nilai !== null && $setting->nilai !== '') {
            return $setting->nilai;
        }

        return $default;
    }

    /**
     * Simpan atau perbarui pengaturan berdasarkan kunci.
     */
    public static function simpan(string $kunci, ?string $nilai, ?string $keterangan = null): self
    {
        $data = ['nilai' => $nilai];
        if ($keterangan !== null) {
            $data['keterangan'] = $keterangan;
        }

        return static::updateOrCreate(['kunci' => $kunci], $data);
    }

    /**
     * Ambil seluruh data identitas & kontak toko sekaligus untuk View Share.
     */
    public static function toko(): array
    {
        $semua = static::pluck('nilai', 'kunci')->toArray();

        $waKasir = !empty($semua['no_wa_kasir']) ? static::formatWa($semua['no_wa_kasir']) : self::DEFAULT_WA;
        $waAdmin = !empty($semua['no_wa_admin']) ? static::formatWa($semua['no_wa_admin']) : self::DEFAULT_WA;

        return [
            'nama' => !empty($semua['nama_toko']) ? $semua['nama_toko'] : self::DEFAULT_NAMA,
            'alamat' => !empty($semua['alamat_toko']) ? $semua['alamat_toko'] : self::DEFAULT_ALAMAT,
            'ongkir_flat' => isset($semua['ongkir_flat']) && $semua['ongkir_flat'] !== '' ? (int) $semua['ongkir_flat'] : self::DEFAULT_ONGKIR,
            'no_wa_kasir' => $waKasir,
            'no_wa_admin' => $waAdmin,
        ];
    }

    /**
     * Normalisasi nomor HP/WA menjadi format internasional 628... agar aman untuk link wa.me
     */
    public static function formatWa(string $nomor): string
    {
        $clean = preg_replace('/[^0-9]/', '', $nomor);

        if ($clean === '') {
            return self::DEFAULT_WA;
        }

        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }

        if (str_starts_with($clean, '8')) {
            return '62' . $clean;
        }

        return $clean;
    }
}
