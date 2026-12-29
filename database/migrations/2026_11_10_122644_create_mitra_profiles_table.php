<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('nik', 30)->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('description')->nullable();

            $table->string('identity_card')->nullable();
            $table->boolean('is_verified')->default(false);

            $table->decimal('balance', 15, 2)->default(0);
            $table->decimal('rating', 3, 2)->default(0);

            $table->enum('availability', ['available', 'busy', 'offline'])
                  ->default('offline');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_profiles');
    }
};