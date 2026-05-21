<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class mobil extends Model
{
    use HasFactory;
    protected $fillable = [
        'gambar',
        'nama',
        'deskripsi',
        'harga',
        'stok',
    ];
}
