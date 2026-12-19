<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $legacyPottery = Category::where('slug', 'tembikar')->first();
        if ($legacyPottery && ! Category::where('slug', 'gerabah')->exists()) {
            $legacyPottery->update(['name' => 'Gerabah', 'slug' => 'gerabah']);
        }

        $categories = [
            'Anyaman' => 'Woven Crafts',
            'Tenun/Songket' => 'Weaving & Songket',
            'Bordir' => 'Embroidery',
            'Ukiran Kayu' => 'Wood Carving',
            'Rencong & Logam' => 'Rencong & Metal',
            'Gerabah' => 'Pottery',
            'Aksesoris' => 'Accessories',
            'Souvenir' => 'Souvenirs',
        ];

        foreach ($categories as $name => $englishName) {
            Category::updateOrCreate(
                ['slug' => Str::slug(str_replace('/', '-', $name))],
                [
                    'name' => $name,
                    'name_translations' => ['id' => $name, 'en' => $englishName],
                    'icon' => '✦',
                ]
            );
        }
    }
}
