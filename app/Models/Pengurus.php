<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    use HasFactory;

    protected $table = 'pengurus';

    protected $fillable = [
        'nama',
        'alamat',
        'tanggal_lahir',
    ];

    public function pengurus()
    {
        return $this->hasMany(Pengurus::class);
    }
}
