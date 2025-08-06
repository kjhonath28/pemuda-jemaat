<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    protected $table = 'keuangan';

    protected $fillable = [
        'tanggal',
        'jenis',       // pemasukan | pengeluaran
        'kategori',
        'jumlah',
        'keterangan',
    ];

    // casting otomatis
    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'decimal:2',
    ];
}
