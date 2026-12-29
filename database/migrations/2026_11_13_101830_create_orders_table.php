<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi pengguna
            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('mitra_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Relasi kategori
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Informasi pesanan
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('location');
            $table->dateTime('schedule');

            // Informasi pembayaran
            $table->decimal('price', 12, 2)->default(0);

            // Status pesanan
            $table->enum('status', [
                'pending',
                'accepted',
                'processing',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};