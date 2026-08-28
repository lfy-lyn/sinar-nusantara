<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $fillable = ['penjualan_id', 'barang_id', 'qty', 'harga_jual', 'subtotal'];

    protected function casts(): array
    {
        return ['harga_jual' => 'decimal:2', 'subtotal' => 'decimal:2'];
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
