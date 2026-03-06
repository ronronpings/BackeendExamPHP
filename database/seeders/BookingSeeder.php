<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customerIds = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->pluck('id');
        $tickets = Ticket::query()->get();

        $statusPool = [
            Booking::STATUS_PENDING,
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_CANCELLED,
        ];

        for ($i = 0; $i < 20; $i++) {
            $ticket = $tickets->random();

            Booking::factory()->create([
                'user_id' => $customerIds->random(),
                'ticket_id' => $ticket->id,
                'quantity' => fake()->numberBetween(1, min(4, $ticket->quantity)),
                'status' => fake()->randomElement($statusPool),
            ]);
        }
    }
}
