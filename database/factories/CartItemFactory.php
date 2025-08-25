<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItem>
 */
class CartItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cart_id'=>Cart::factory(),
            'product_id'=>Product::factory(),
            'quantity'=>fake()->numberBetween(0,3),
            'unit_price'=>fake()->randomFloat(2,2000,10000),//(values after decimal,min value,max value)

        ];
    }
}
