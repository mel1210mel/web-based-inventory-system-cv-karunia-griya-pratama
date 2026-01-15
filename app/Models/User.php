<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi opsional (tergantung modelmu)
    public function masuk() {
        return $this->hasOne(\App\Models\Masuk::class);
    }

    public function keluar() {
        return $this->hasOne(\App\Models\Keluar::class);
    }

    // Helper role check
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isSupplier() {
        return $this->role === 'supplier';
    }

    public function isCustomer() {
        return $this->role === 'customer';
    }
}
