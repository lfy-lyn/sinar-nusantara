<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasukDetail extends Model
{
    protected $fillable = ['barang_id', 'barang_masuk_id', 'qty', 'harga_beli'];

    protected function casts(): array
    {
        return ['harga_beli' => 'decimal:2'];
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class);
    }
}
