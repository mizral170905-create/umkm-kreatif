<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed the product categories.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Kuliner', 'slug' => 'kuliner', 'icon' => 'utensils', 'tagline' => 'Rasa rumahan yang mendunia'],
            ['name' => 'Fesyen', 'slug' => 'fesyen', 'icon' => 'shirt', 'tagline' => 'Tenun, batik, dan gaya yang bercerita'],
            ['name' => 'Kriya', 'slug' => 'kriya', 'icon' => 'palette', 'tagline' => 'Kerajinan tangan khas tiap daerah'],
            ['name' => 'Kecantikan', 'slug' => 'kecantikan', 'icon' => 'sparkles', 'tagline' => 'Racikan alami untuk perawatan diri'],
            ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'icon' => 'home', 'tagline' => 'Dekorasi hangat untuk ruang favorit'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'icon' => 'gem', 'tagline' => 'Detail kecil yang bikin berbeda'],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
