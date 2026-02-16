<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class anggota extends Model
{
    protected $table = 'anggotas';
    protected $primaryKey = 'id_anggota';
    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'no_telp',
        'status_aktif',
    ];
}
