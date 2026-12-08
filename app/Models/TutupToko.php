<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutupToko extends Model
{
    protected $table = 'tutup_tokos';

    protected $fillable = ['tanggal_operasional', 'waktu', 'dilakukan_oleh', 'total_waste'];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'waktu' => 'datetime',
    ];

    public function dilakukanOleh()
    {
        return $this->belongsTo(Karyawan::class, 'dilakukan_oleh');
    }
}