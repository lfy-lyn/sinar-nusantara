<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    protected $fillable = ['nama', 'alamat'];

    public function barangMasuks() { return $this->hasMany(BarangMasuk::class); }
    public function penjualans() { return $this->hasMany(Penjualan::class); }
    public function transferGudangAsal() { return $this->hasMany(TransferGudang::class, 'gudang_asal'); }
    public function transferGudangTujuan() { return $this->hasMany(TransferGudang::class, 'gudang_tujuan'); }
}