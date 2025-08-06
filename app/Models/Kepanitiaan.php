<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kepanitiaan extends Model
{
    protected $table = 'kepanitiaan'; // PENTING: nama tabel yang benar

    protected $fillable = [
        'nama',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    public function anggota()
    {
        return $this->hasMany(AnggotaKepanitiaan::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'anggota_kepanitiaan')
                    ->withTimestamps();
    }

    public function rapat()
{
    return $this->hasMany(RapatPanitia::class);
}

}
