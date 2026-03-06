<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookings = Booking::query()->with('ticket')->get();

        foreach ($bookings as $booking) {
            $status = match ($booking->status) {
                Booking::STATUS_CONFIRMED => fake()->randomElement([
                    Payment::STATUS_SUCCESS,
                    Payment::STATUS_SUCCESS,
                    Payment::STATUS_FAILED,
                ]),
                Booking::STATUS_CANCELLED => Payment::STATUS_REFUNDED,
                default => Payment::STATUS_FAILED,
            };

            Payment::factory()->create([
                'booking_id' => $booking->id,
                'amount' => round(((float) $booking->ticket->price) * $booking->quantity, 2),
                'status' => $status,
            ]);
        }
    }
}
