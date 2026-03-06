<?php

namespace Tests\Unit;

use App\Services\PaymentService;
use PHPUnit\Framework\TestCase;

class PaymentServiceTest extends TestCase
{
    public function test_payment_service_returns_forced_success(): void
    {
        $service = new PaymentService();
        $result = $service->process(100.00, 'success');

        $this->assertSame('success', $result['status']);
        $this->assertSame(100.00, $result['amount']);
        $this->assertArrayHasKey('reference', $result);
    }

    public function test_payment_service_returns_forced_failed(): void
    {
        $service = new PaymentService();
        $result = $service->process(100.00, 'failed');

        $this->assertSame('failed', $result['status']);
        $this->assertSame(100.00, $result['amount']);
        $this->assertArrayHasKey('reference', $result);
    }
}
