<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapat extends Model
{
    protected $table = 'rapat';

    protected $fillable = [
        'judul',
        'tanggal',
        'waktu',
        'tempat',
        'peserta',
        'hasil',
        'lampiran',
    ];
}
