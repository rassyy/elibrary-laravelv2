<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknologi',  'slug' => 'teknologi',  'description' => 'Buku tentang IT, programming, dan teknologi'],
            ['name' => 'Fiksi',      'slug' => 'fiksi',      'description' => 'Novel, cerpen, dan karya sastra fiksi'],
            ['name' => 'Sains',      'slug' => 'sains',      'description' => 'Ilmu pengetahuan alam dan eksak'],
            ['name' => 'Bisnis',     'slug' => 'bisnis',     'description' => 'Manajemen, ekonomi, dan kewirausahaan'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'description' => 'Buku ajar dan referensi akademik'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
