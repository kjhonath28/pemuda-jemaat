<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AbsensiRapatPanitia;
use App\Models\Kepanitiaan;

class RapatPanitia extends Model
{
    protected $table = 'rapat_panitia'; // Fix pluralisasi

    protected $fillable = [
        'kepanitiaan_id','judul', 'waktu', 'lokasi', 'deskripsi'
    ];

    public function kepanitiaan()
{
    return $this->belongsTo(Kepanitiaan::class);
}

public function absensi()
{
    return $this->hasMany(AbsensiRapatPanitia::class, 'rapat_id');
}
}
