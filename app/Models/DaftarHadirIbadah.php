<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Jadwal;

class DaftarHadirIbadah extends Model
{
    use HasFactory;

    protected $table = 'daftar_hadir_ibadah';

    protected $fillable = [
        'jadwal_id',
        'nama_jemaat',
        'status_hadir'
    ];

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }
}

