<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'SKU',
        'nama_barang',
        'category_id',
        'satuan',
        'harga_pokok',
        'harga_jual',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'harga_pokok' => 'decimal:2',
            'harga_jual' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function barangMasukDetails()
    {
        return $this->hasMany(BarangMasukDetail::class);
    }
    public function penjualanDetails()
    {
        return $this->hasMany(PenjualanDetail::class);
    }
    public function transferGudangDetails()
    {
        return $this->hasMany(TransferGudangDetail::class);
    }

    // Helper stok real-time per gudang (sesuai ketentuan: stok dihitung dari histori transaksi)
    public function stokDiGudang(int $gudangId): int
    {
        $masuk = $this->barangMasukDetails()
            ->whereHas('barangMasuk', fn($q) => $q->where('gudang_id', $gudangId)->where('status', 'aktif'))
            ->sum('qty');

        $keluarJual = $this->penjualanDetails()
            ->whereHas('penjualan', fn($q) => $q->where('gudang_id', $gudangId)->where('status', 'aktif'))
            ->sum('qty');

        $transferKeluar = $this->transferGudangDetails()
            ->whereHas('transferGudang', fn($q) => $q->where('gudang_asal', $gudangId)->where('status', 'aktif'))
            ->sum('qty');

        $transferMasuk = $this->transferGudangDetails()
            ->whereHas('transferGudang', fn($q) => $q->where('gudang_tujuan', $gudangId)->where('status', 'aktif'))
            ->sum('qty');

        return $masuk + $transferMasuk - $keluarJual - $transferKeluar;
    }
}
