<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'karyawan_id', 'tanggal_operasional', 'jam_mulai', 'jam_selesai',
        'modal_awal', 'kas_akhir_fisik', 'kas_akhir_sistem',
        'selisih_kas', 'status', 'ditutup_oleh', 'kas_disetor',
    ];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
        'modal_awal' => 'decimal:2',
        'kas_akhir_fisik' => 'decimal:2',
        'kas_akhir_sistem' => 'decimal:2',
        'selisih_kas' => 'decimal:2',
    ];


    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

        public function pesananOnlines()
    {
        return $this->hasMany(PesananOnline::class);
    }
}
