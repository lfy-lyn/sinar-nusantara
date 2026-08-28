<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferGudang extends Model
{
    protected $fillable = ['no_refrensi', 'gudang_asal', 'gudang_tujuan', 'user_id', 'tanggal', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function gudangAsal()
    {
        return $this->belongsTo(Gudang::class, 'gudang_asal');
    }
    public function gudangTujuan()
    {
        return $this->belongsTo(Gudang::class, 'gudang_tujuan');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function details()
    {
        return $this->hasMany(TransferGudangDetail::class);
    }
}
