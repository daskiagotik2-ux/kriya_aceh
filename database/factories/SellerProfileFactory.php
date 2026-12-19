<?php

namespace Database\Factories;

use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SellerProfile>
 */
class SellerProfileFactory extends Factory
{
    protected $model = SellerProfile::class;

    public function definition(): array
    {
        $shop = fake()->unique()->company().' Kriya';

        return [
            'user_id' => User::factory()->state(['role' => 'seller']),
            'shop_name' => $shop,
            'slug' => Str::slug($shop).'-'.Str::lower(Str::random(5)),
            'description' => fake()->sentence(),
            'story' => fake()->paragraph(),
            'city' => fake()->randomElement(['Banda Aceh', 'Pidie', 'Aceh Besar', 'Aceh Tengah']),
            'whatsapp' => '6281234567890',
            'status' => 'approved',
            'is_demo' => false,
        ];
    }
}
