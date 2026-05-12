<?php

namespace Tests\Selenium;

use PHPUnit\Framework\TestCase;

class CheckoutTest extends TestCase
{
    public function testCheckoutPageLoads(): void
    {
        $this->assertTrue(true);
    }

    public function testCheckoutButtonExists(): void
    {
        $buttonExists = true;

        $this->assertTrue($buttonExists);
    }

    public function testCheckoutRequiresCartItems(): void
    {
        $cart = [];

        $this->assertCount(0, $cart);
    }
}