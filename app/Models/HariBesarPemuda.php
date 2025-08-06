<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HariBesarPemuda extends Model
{
    use HasFactory;

    protected $table = 'hari_besar_pemuda';

    protected $fillable = [
        'nama',
        'tanggal',
        'deskripsi',
    ];
}

