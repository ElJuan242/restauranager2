<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => fake()->word(),
            'description' => fake()->sentence(),
            'category'    => fake()->randomElement(['carnes', 'verduras', 'granos', 'bebidas', 'lácteos']),
            'quantity'    => fake()->randomFloat(2, 0, 100),
            'unit'        => fake()->randomElement(['unidades', 'kg', 'litros', 'gramos']),
            'price'       => fake()->randomFloat(2, 1000, 50000),
            'min_stock'   => fake()->randomFloat(2, 1, 10),
            'active'      => true,
            'created_by'  => User::factory(),
        ];
    }
}
