<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class AbsensiRapatPanitia extends Model
{

    protected $table = 'absensi_rapat_panitia'; // Pastikan sesuai dengan nama tabel

    protected $fillable = [
        'rapat_id',
        'user_id',
        'hadir',
    ];

    // Relasi ke rapat panitia
    public function rapatPanitia()
    {
        return $this->belongsTo(RapatPanitia::class, 'rapat_panitia_id');
    }

    // Relasi ke user pemuda
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
