<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produk_id',
        'nama_pemesan',
        'jumlah',
        'alamat',
        'catatan',
        'kurir',
        'metode_pembayaran',
        'status',
        'total_harga',
    ];

    /**
     * Relasi ke produk (setiap order punya satu produk)
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    /**
     * Relasi ke user (pembeli)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
