<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukaToko extends Model
{
    protected $table = 'buka_tokos';

    protected $fillable = [
        'tanggal_operasional',
        'waktu',
        'dibuka_oleh',
        'catatan',
    ];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'waktu' => 'datetime',
    ];

    public function dibukaOleh()
    {
        return $this->belongsTo(Karyawan::class, 'dibuka_oleh');
    }

    /**
     * Cek status operasional toko hari ini:
     * - 'belum_buka': Belum ada pembukaan operasional hari ini oleh Admin
     * - 'buka': Sudah dibuka oleh Admin dan belum ditutup
     * - 'tutup': Sudah ditutup harian oleh Admin (operasional hari ini selesai)
     */
    public static function statusHariIni(): string
    {
        $hariIni = today();

        // 1. Jika sudah ada catatan tutup toko hari ini -> TUTUP
        if (TutupToko::whereDate('tanggal_operasional', $hariIni)->exists()) {
            return 'tutup';
        }

        // 2. Jika sudah ada catatan buka toko hari ini -> BUKA
        if (self::whereDate('tanggal_operasional', $hariIni)->exists()) {
            return 'buka';
        }

        // 3. Jika belum keduanya -> BELUM BUKA
        return 'belum_buka';
    }

    public static function isBuka(): bool
    {
        return self::statusHariIni() === 'buka';
    }

    public static function isTutup(): bool
    {
        return self::statusHariIni() === 'tutup';
    }

    public static function isBelumBuka(): bool
    {
        return self::statusHariIni() === 'belum_buka';
    }
}
