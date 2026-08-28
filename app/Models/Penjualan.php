<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = ['no_invoice', 'gudang_id', 'pelanggan_id', 'user_id', 'tanggal', 'total', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'total' => 'decimal:2'];
    }

    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }
}
