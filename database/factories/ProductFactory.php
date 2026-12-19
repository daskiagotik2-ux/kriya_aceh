<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\SellerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'seller_profile_id' => SellerProfile::factory(),
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraph(),
            'material' => fake()->randomElement(['Kayu pilihan', 'Benang katun', 'Rotan alami', 'Perak']),
            'dimension' => '20 x 15 cm',
            'price' => fake()->numberBetween(50000, 800000),
            'stock' => fake()->numberBetween(1, 25),
            'weight' => fake()->numberBetween(200, 2000),
            'is_active' => true,
            'is_demo' => false,
        ];
    }
}
