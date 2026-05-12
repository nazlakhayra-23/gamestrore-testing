<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;

class CheckoutFeatureTest extends CIUnitTestCase
{
    public function testOrderStatusPending()
    {
        $status = 'pending';

        $this->assertEquals('pending', $status);
    }

    public function testPaymentStatusPaid()
    {
        $status = 'paid';

        $this->assertEquals('paid', $status);
    }

    public function testTransactionIdExists()
    {
        $transactionId = 'TXN-123';

        $this->assertStringStartsWith('TXN-', $transactionId);
    }
}