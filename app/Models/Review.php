<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_id',
        'mitra_id',
        'rating',
        'comment',
    ];

    // Relasi ke pesanan
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relasi ke mitra
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }
}