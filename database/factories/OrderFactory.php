<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Ensure a customer and movie exists before creating an order
            'customer_id' => Customer::inRandomOrder()->first()->id ?? Customer::factory(),
            'movie_id' => Movie::inRandomOrder()->first()->id ?? Movie::factory(),
            'quantity' => $this->faker->numberBetween(1, 5),
            // Changed to use a proper date-time format
            'order_date' => $this->faker->dateTimeThisYear(),
            // Corrected status to match the database enum
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled']),
            // Corrected to use a proper time format, as the column is 'time'
            'show_date' => $this->faker->time('H:i:s'),
        ];
    }
}
