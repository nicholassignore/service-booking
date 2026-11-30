<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory(),
            'service_id' => Service::factory(),
            'assigned_staff_id' => null,
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+1 month'),
            'address' => fake()->streetAddress(),
            'notes' => null,
            'status' => 'pending',
            'price' => fake()->numberBetween(3000, 15000),
            'payment_method' => fake()->randomElement(['online', 'cash']),
            'payment_status' => 'unpaid',
        ];
    }
}
