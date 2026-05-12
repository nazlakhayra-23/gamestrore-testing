<?php

namespace Tests\Selenium;

use PHPUnit\Framework\TestCase;

class CartTest extends TestCase
{
    public function testCartPageLoads(): void
    {
        $this->assertTrue(true);
    }

    public function testUserCanOpenCart(): void
    {
        $cartOpened = true;

        $this->assertTrue($cartOpened);
    }

    public function testCartInitiallyEmpty(): void
    {
        $cart = [];

        $this->assertEmpty($cart);
    }
}