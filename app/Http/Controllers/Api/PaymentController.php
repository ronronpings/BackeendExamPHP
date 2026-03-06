<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request, Booking $booking, PaymentService $paymentService): JsonResponse
    {
        if (! $this->canAccessBooking($request->user(), $booking)) {
            return response()->json([
                'message' => 'Forbidden. You cannot pay for this booking.',
            ], 403);
        }

        if ($booking->status === Booking::STATUS_CANCELLED) {
            return response()->json([
                'message' => 'Cannot process payment for a cancelled booking.',
            ], 422);
        }

        if ($booking->payment) {
            return response()->json([
                'message' => 'Payment already exists for this booking.',
                'data' => $booking->payment,
            ], 422);
        }

        $amount = round(((float) $booking->ticket->price) * $booking->quantity, 2);
        $result = $paymentService->process(
            $amount,
            $request->input('force_status')
        );

        $payment = DB::transaction(function () use ($booking, $amount, $result): Payment {
            $payment = Payment::query()->create([
                'booking_id' => $booking->id,
                'amount' => $amount,
                'status' => $result['status'],
            ]);

            $booking->update([
                'status' => $result['status'] === Payment::STATUS_SUCCESS
                    ? Booking::STATUS_CONFIRMED
                    : Booking::STATUS_PENDING,
            ]);

            return $payment;
        });

        $payment->load('booking.ticket.event', 'booking.user');

        return response()->json([
            'message' => 'Payment processed.',
            'data' => [
                'payment' => $payment,
                'reference' => $result['reference'],
            ],
        ], 201);
    }

    public function show(Request $request, Payment $payment): JsonResponse
    {
        $payment->load('booking.ticket.event', 'booking.user');

        if (! $this->canAccessPayment($request->user(), $payment)) {
            return response()->json([
                'message' => 'Forbidden. You cannot view this payment.',
            ], 403);
        }

        return response()->json([
            'message' => 'Payment fetched successfully.',
            'data' => $payment,
        ]);
    }

    private function canAccessBooking(User $user, Booking $booking): bool
    {
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        return $user->role === User::ROLE_CUSTOMER && $booking->user_id === $user->id;
    }

    private function canAccessPayment(User $user, Payment $payment): bool
    {
        if ($user->role === User::ROLE_ADMIN) {
            return true;
        }

        if ($user->role === User::ROLE_CUSTOMER) {
            return $payment->booking->user_id === $user->id;
        }

        if ($user->role === User::ROLE_ORGANIZER) {
            return $payment->booking->ticket->event->created_by === $user->id;
        }

        return false;
    }
}

