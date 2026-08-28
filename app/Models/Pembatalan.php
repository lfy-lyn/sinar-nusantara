<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembatalan extends Model
{
    protected $fillable = ['no_referensi', 'transaksi_type', 'transaksi_id', 'alasan', 'tanggal', 'user_id'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    // Custom morph karena kolommu bernama transaksi_type/transaksi_id, bukan default *_type/*_id
    public function transaksi()
    {
        return $this->morphTo(__FUNCTION__, 'transaksi_type', 'transaksi_id');
    }

    public function user() { return $this->belongsTo(User::class); }
}
