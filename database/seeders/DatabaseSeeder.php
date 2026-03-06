<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin One',
            'email' => 'admin1@example.com',
        ]);
        User::factory()->admin()->create([
            'name' => 'Admin Two',
            'email' => 'admin2@example.com',
        ]);

        User::factory()->organizer()->count(3)->create([
            'password' => 'password123',
        ]);
        User::factory()->customer()->count(10)->create([
            'password' => 'password123',
        ]);

        $this->call([
            EventSeeder::class,
            TicketSeeder::class,
            BookingSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
