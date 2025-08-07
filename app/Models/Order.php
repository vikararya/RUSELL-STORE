<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $fillable = [
    'nama',
    'alamat',
    'size',
    'produk_id',
    'status',
    'harga',
    'no_resi',
    'nomor_hp',
];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function payment()
{
    return $this->hasOne(Payment::class);
}

public function details()
{
    return $this->hasMany(OrderDetail::class);
}

}
