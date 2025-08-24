<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::inRandomOrder()->first()?->id,
            'name' => fake()->words(2,true),
            'description'=>fake()->randomElement(['Embroided suit','Printed suit','Formal suit','Semi Formal suit']),
            'price'=>fake()->numberBetween('3000','6500'),
            'stock'=>fake()->numberBetween('0','100'),
            'is_active'=>fake()->boolean(),
        ];
    }
}
