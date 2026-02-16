<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_anggota';
    protected $fillable = [
        'id_peminjaman', 
        'tgl_kembali',
        'terlambat',
        'denda'
    ];

    //RELASI
    public function peminjaman(){
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman');
    }
}
