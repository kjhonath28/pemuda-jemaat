<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Kepanitiaan;

class AnggotaKepanitiaan extends Model
{
    protected $table = 'anggota_kepanitiaan'; // pastikan sesuai dengan nama tabel kamu

    protected $fillable = [
        'user_id',
        'kepanitiaan_id',
        'status', // menunggu, diterima, ditolak
    ];

    // Relasi ke User
    public function user() {
    return $this->belongsTo(User::class);
}

public function kepanitiaan() {
    return $this->belongsTo(Kepanitiaan::class);
}

}
