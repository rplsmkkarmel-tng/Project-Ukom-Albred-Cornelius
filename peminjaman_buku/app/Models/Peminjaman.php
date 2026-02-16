<?php

namespace App\Models;
use App\Models\anggota;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    
    protected $fillable = [
        'id_anggota',
        'tgl_pinjam',
        'tgl_jatuh_tenpo',
        'status_pinjam'
    ];

    public function anggota(){
        return $this->belongsTo(anggota::class, 'id_anggota');
    }
}
