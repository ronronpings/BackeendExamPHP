<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizers = User::query()
            ->where('role', User::ROLE_ORGANIZER)
            ->pluck('id');

        // Generate exactly 5 events owned by organizer accounts.
        Event::factory()
            ->count(5)
            ->sequence(fn () => ['created_by' => $organizers->random()])
            ->create();
    }
}
