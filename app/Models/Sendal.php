<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sendal extends Model
{
   protected $fillable = [
    'nama_sendal',
    'merk',
    'stok',
    'harga'
];
}
