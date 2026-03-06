<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBooking
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $routeTicket = $request->route('ticket');
        $ticketId = is_object($routeTicket) ? $routeTicket->id : (int) $routeTicket;

        $hasExistingBooking = Booking::query()
            ->where('user_id', $user?->id)
            ->where('ticket_id', $ticketId)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->exists();

        if ($hasExistingBooking) {
            return response()->json([
                'message' => 'Double booking is not allowed for this ticket.',
            ], 409);
        }

        return $next($request);
    }
}

