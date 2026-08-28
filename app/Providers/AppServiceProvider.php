<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\BarangMasuk;
use App\Models\Penjualan;
use App\Models\TransferGudang;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::morphMap([
            'barang_masuk' => BarangMasuk::class,
            'penjualan' => Penjualan::class,
            'transfer_gudang' => TransferGudang::class,
        ]);
    }
}