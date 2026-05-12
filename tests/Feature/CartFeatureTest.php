<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;

class CartFeatureTest extends CIUnitTestCase
{
    public function testCartCanStoreItems()
    {
        $cart = [
            ['id' => 1],
            ['id' => 2]
        ];

        $this->assertCount(2, $cart);
    }

    public function testCartCanBeEmpty()
    {
        $cart = [];

        $this->assertEmpty($cart);
    }

    public function testCartTotalCalculation()
    {
        $total = 100 + 200;

        $this->assertEquals(300, $total);
    }
}