<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Ticket $ticket): JsonResponse
    {
        $requestedQuantity = (int) $request->integer('quantity');
        $reservedQuantity = Booking::query()
            ->where('ticket_id', $ticket->id)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->sum('quantity');
        $availableQuantity = $ticket->quantity - $reservedQuantity;

        if ($requestedQuantity > $availableQuantity) {
            return response()->json([
                'message' => 'Not enough ticket quantity available.',
                'data' => [
                    'available_quantity' => max(0, $availableQuantity),
                ],
            ], 422);
        }

        $booking = Booking::query()->create([
            'user_id' => $request->user()->id,
            'ticket_id' => $ticket->id,
            'quantity' => $requestedQuantity,
            'status' => Booking::STATUS_PENDING,
        ]);

        $booking->load('ticket.event', 'payment');

        return response()->json([
            'message' => 'Booking created successfully.',
            'data' => $booking,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::query()
            ->where('user_id', $request->user()->id)
            ->with('ticket.event', 'payment')
            ->latest()
            ->paginate((int) $request->integer('per_page', 10));

        return response()->json([
            'message' => 'Bookings fetched successfully.',
            'data' => $bookings,
        ]);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        if (! $this->canAccessBooking($request->user(), $booking)) {
            return response()->json([
                'message' => 'Forbidden. You cannot manage this booking.',
            ], 403);
        }

        if ($booking->status === Booking::STATUS_CANCELLED) {
            return response()->json([
                'message' => 'Booking is already cancelled.',
            ], 422);
        }

        DB::transaction(function () use ($booking): void {
            $booking->update(['status' => Booking::STATUS_CANCELLED]);

            if ($booking->payment && $booking->payment->status === Payment::STATUS_SUCCESS) {
                $booking->payment->update(['status' => Payment::STATUS_REFUNDED]);
            }
        });

        $booking->refresh()->load('ticket.event', 'payment');

        return response()->json([
            'message' => 'Booking cancelled successfully.',
            'data' => $booking,
        ]);
    }

    private function canAccessBooking(User $user, Booking $booking): bool
    {
        return $user->role === User::ROLE_ADMIN || $booking->user_id === $user->id;
    }
}
