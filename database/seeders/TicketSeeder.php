<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['VIP', 'Standard', 'Early Bird'];
        $events = Event::query()->get();

        // Create exactly 3 ticket tiers per event => 15 tickets total.
        foreach ($events as $event) {
            foreach ($types as $type) {
                Ticket::factory()->create([
                    'event_id' => $event->id,
                    'type' => $type,
                ]);
            }
        }
    }
}
