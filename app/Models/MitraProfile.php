<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MitraProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nik',
        'profile_photo',
        'description',
        'identity_card',
        'is_verified',
        'balance',
        'rating',
        'availability',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'balance' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}