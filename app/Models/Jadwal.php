<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'tanggal', 'waktu', 'tempat', 'tema', 'pelayan_firman', 'pengantar_pujian'
    ];

    public function scopeFilter($query, array $filters)
    {
        if ($filters['search'] ?? false) {
            $query->where('tanggal', 'like', '%' . request('search') . '%');
        }
    }
}
