<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    // Izinkan kolom ini untuk mass assignment
    protected $fillable = ['order_id', 'produk_id', 'jumlah', 'harga'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
