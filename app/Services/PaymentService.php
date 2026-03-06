<?php

namespace App\Services;

use App\Models\Payment;

class PaymentService
{
    public function process(float $amount, ?string $forcedStatus = null): array
    {
        $status = $forcedStatus ?? $this->randomStatus();

        return [
            'status' => $status,
            'amount' => round($amount, 2),
            'reference' => 'PAY-'.strtoupper(bin2hex(random_bytes(4))),
        ];
    }

    private function randomStatus(): string
    {
        // Higher chance of success to mimic real-world payment behavior.
        return fake()->randomElement([
            Payment::STATUS_SUCCESS,
            Payment::STATUS_SUCCESS,
            Payment::STATUS_FAILED,
        ]);
    }
}

