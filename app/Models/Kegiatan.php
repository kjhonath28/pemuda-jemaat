<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan'; // <-- kasih tahu Laravel nama tabelnya eksplisit

    protected $fillable = [
    'nama_kegiatan', 'tanggal', 'waktu', 'tempat', 'deskripsi', 'penanggung_jawab'
];
}
