<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = [
            Payment::STATUS_SUCCESS,
            Payment::STATUS_FAILED,
            Payment::STATUS_REFUNDED,
        ];

        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->randomFloat(2, 20, 1500),
            'status' => fake()->randomElement($statuses),
        ];
    }
}
