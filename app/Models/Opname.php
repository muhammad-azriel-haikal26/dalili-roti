<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opname extends Model
{
    protected $fillable = ['shift_id', 'waktu', 'dilakukan_oleh', 'catatan'];

    protected $casts = ['waktu' => 'datetime'];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function dilakukanOleh()
    {
        return $this->belongsTo(Karyawan::class, 'dilakukan_oleh');
    }

    public function detail()
    {
        return $this->hasMany(OpnameDetail::class);
    }
}