<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// 1. TAMBAHKAN DUA BARIS IMPORT INI DI ATAS
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

// 2. TAMBAHKAN "implements FilamentUser" DI SAMPING KELASNYA
class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name', 'email','google_id', 'password', 'phone', 'address', 'role', 'wallet_balance'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 3. TAMBAHKAN FUNGSI SAKTI INI DI DALAM KELAS
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        // Semua role ini boleh masuk admin panel, KECUALI 'warga'
        return in_array($this->role, ['admin', 'admin_dlh', 'admin_bank_sampah', 'pengrajin']);
    }

     // Relasi kalau dia Admin Bank Sampah
    public function wasteBanks() {
        return $this->hasMany(WasteBank::class, 'admin_id');
    }

    // Relasi Warga ke Transaksi Setor Sampah
    public function transactions() {
        return $this->hasMany(Transaction::class);
    }

    // Relasi Pengrajin ke Produk Marketplace
    public function products() {
        return $this->hasMany(Product::class);
    }

    // Relasi Warga/Pembeli ke Order Marketplace
    public function orders() {
        return $this->hasMany(Order::class);
    }
}
