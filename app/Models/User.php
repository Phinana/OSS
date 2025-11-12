<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /// Atribut yang dapat diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'location',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

/// Atribut yang dienkripsi
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

/// Relasi ke Toko
    public function store()
    {
        return $this->hasOne(Store::class);
    }

/// Relasi ke Produk
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

/// Relasi ke Pesanan
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

/// Relasi ke Log Email
    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }
}
