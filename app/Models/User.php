<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = ['role_id', 'name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- INI YANG WAJIB DITAMBAH UNTUK FILAMENT V5 ---
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
        // nanti kalau mau dibatasi, misal:
        // return $this->role?->name === 'admin' || $this->role?->name === 'operator';
    }
    // ---------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    public function transferGudangs()
    {
        return $this->hasMany(TransferGudang::class);
    }

    public function pembatalans()
    {
        return $this->hasMany(Pembatalan::class);
    }
}