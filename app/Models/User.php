<?php

namespace App\Models;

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
        'phone',
        'status',
        'firebase_uid',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi profil customer
    public function customerProfile()
    {
        return $this->hasOne(CustomerProfile::class);
    }

    // Relasi profil mitra
    public function mitraProfile()
    {
        return $this->hasOne(MitraProfile::class);
    }

    // Relasi alamat
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    // Relasi ulasan yang diberikan Customer
public function reviewsGiven()
{
    return $this->hasMany(Review::class, 'customer_id');
}

// Relasi ulasan yang diterima Mitra
public function reviewsReceived()
{
    return $this->hasMany(Review::class, 'mitra_id');
}
}
