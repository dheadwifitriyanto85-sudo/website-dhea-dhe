<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'kode_trx',
        'kode_brng',
        'jumlah',
        'sub_total',
    ];
}
