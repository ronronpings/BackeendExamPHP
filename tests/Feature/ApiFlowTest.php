<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Test Customer',
            'email' => 'testcustomer@example.com',
            'phone' => '09171234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.user.email', 'testcustomer@example.com');
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->customer()->create(['password' => 'password123']);

        $response = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertOk()->assertJsonStructure(['data' => ['token']]);
    }

    public function test_admin_can_create_event(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'password123']);

        $token = $this->postJson('/api/v1/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->json('data.token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])->postJson('/api/v1/events', [
            'title' => 'API Test Event',
            'description' => 'Test event',
            'date' => now()->addDay()->format('Y-m-d H:i:s'),
            'location' => 'Makati',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.title', 'API Test Event');
    }

    public function test_customer_can_book_ticket(): void
    {
        $organizer = User::factory()->organizer()->create();
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 10]);

        $customer = User::factory()->customer()->create(['password' => 'password123']);
        $token = $this->postJson('/api/v1/login', [
            'email' => $customer->email,
            'password' => 'password123',
        ])->json('data.token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])->postJson("/api/v1/tickets/{$ticket->id}/bookings", [
            'quantity' => 2,
        ]);

        $response->assertStatus(201)->assertJsonPath('data.status', Booking::STATUS_PENDING);
    }

    public function test_customer_can_pay_booking(): void
    {
        $organizer = User::factory()->organizer()->create();
        $event = Event::factory()->create(['created_by' => $organizer->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'price' => 100, 'quantity' => 10]);
        $customer = User::factory()->customer()->create(['password' => 'password123']);
        $booking = Booking::factory()->create([
            'user_id' => $customer->id,
            'ticket_id' => $ticket->id,
            'quantity' => 2,
            'status' => Booking::STATUS_PENDING,
        ]);

        $token = $this->postJson('/api/v1/login', [
            'email' => $customer->email,
            'password' => 'password123',
        ])->json('data.token');

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])->postJson("/api/v1/bookings/{$booking->id}/payment", [
            'force_status' => 'success',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.payment.status', 'success');
    }
}
