<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisProduk extends Model
{
    use HasFactory;

    protected $table = 'jenis_produk';

    protected $fillable = [
        'nama',
        'deskripsi'
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class, 'jenis_id');
    }
}
