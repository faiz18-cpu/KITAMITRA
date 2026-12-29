<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi
    protected $fillable = [
        'customer_id',
        'mitra_id',
        'category_id',
        'title',
        'description',
        'location',
        'schedule',
        'price',
        'status',
    ];

    // Pengaturan tipe data
    protected $casts = [
        'schedule' => 'datetime',
        'price' => 'decimal:2',
    ];

    // Relasi dengan Customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Relasi dengan Mitra
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    // Relasi dengan Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi satu pesanan memiliki satu ulasan
    public function review()
    {
    return $this->hasOne(Review::class);
    }
}