<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_name'      => fake()->name(),
            'client_phone'     => fake()->phoneNumber(),
            'client_email'     => fake()->email(),
            'reservation_date' => fake()->dateTimeBetween('+1 hour', '+1 month'),
            'people_count'     => fake()->numberBetween(1, 12),
            'table_number'     => fake()->randomElement(['1', '2', '3', '4', '5', '6', '7', '8', '9', '10']),
            'status'           => fake()->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
            'notes'            => fake()->optional()->sentence(),
            'created_by'       => User::factory(),
        ];
    }
}
