<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'kategori_id', 'nama', 'harga', 'foto_url',
        'stok_minimum', 'kapasitas_etalase', 'stok_cache', 'aktif',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function mutasiStoks()
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class);
    }

    public function pesananOnlineDetails()
    {
        return $this->hasMany(PesananOnlineDetail::class);
    }

    public function cekNotifikasiRestock(): void
    {
    if ($this->stok_cache > $this->stok_minimum) {
        return;
    }

    $sudahAdaNotifAktif = PermintaanRestock::where('produk_id', $this->id)
        ->whereIn('status', ['menunggu', 'diproses'])
        ->exists();

    if ($sudahAdaNotifAktif) {
        return;
    }

    PermintaanRestock::create([
        'produk_id' => $this->id,
        'tanggal_operasional' => today(),
        'stok_saat_notif' => $this->stok_cache,
        'status' => 'menunggu',
        'waktu_notif' => now(),
    ]); 
    }
}