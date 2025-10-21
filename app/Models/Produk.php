<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'status',
        'deskripsi',
        'gambar'
    ];

public function user()
{
    return $this->belongsTo(User::class); // penjual produk
}

public function orders()
{
    return $this->hasMany(Order::class);
}

}
