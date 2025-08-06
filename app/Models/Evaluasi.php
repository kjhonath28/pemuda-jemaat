<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';

protected $fillable = [
    'tanggal_pelayanan',
    'jenis_pelayanan',
    'nama_pelayan',
    'penilai',
    'nilai',
    'komentar',
];
}
