<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'kode_brng',
        'nama_brng',
        'harga',
        'merek',
        'jumlah',
    ];
}
