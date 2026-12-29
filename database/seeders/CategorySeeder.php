<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan kategori selain dua kategori resmi
        Category::whereNotIn('slug', [
            'teman-temani',
            'antar-titip'
        ])->update([
            'is_active' => false
        ]);

        // Kategori 1: Teman Temani
        Category::updateOrCreate(
            ['slug' => 'teman-temani'],
            [
                'name' => 'Teman Temani',
                'description' => 'Layanan menemani customer untuk berbagai aktivitas.',
                'icon' => '🤝',
                'is_active' => true,
            ]
        );

        // Kategori 2: Antar & Titip
        Category::updateOrCreate(
            ['slug' => 'antar-titip'],
            [
                'name' => 'Antar & Titip',
                'description' => 'Layanan antar barang, membeli kebutuhan, dan titipan customer.',
                'icon' => '🛵',
                'is_active' => true,
            ]
        );
    }
}