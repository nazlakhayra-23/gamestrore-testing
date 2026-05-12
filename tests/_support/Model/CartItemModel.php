<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\CartItemModel;

class CartItemModelTest extends TestCase
{
    private CartItemModel $cart;

    protected function setUp(): void
    {
        $this->cart = new CartItemModel();
    }

    public function testGameExistsInCart(): void
    {
        $items = [
            ['id' => 1]
        ];

        $this->assertTrue(
            $this->cart->isGameInCart(
                $items,
                1
            )
        );
    }

    public function testGameNotExistsInCart(): void
    {
        $items = [
            ['id' => 1]
        ];

        $this->assertFalse(
            $this->cart->isGameInCart(
                $items,
                2
            )
        );
    }

    public function testGetUserCart(): void
    {
        $allCarts = [
            [
                'user_id' => 1,
                'game_id' => 10
            ],
            [
                'user_id' => 2,
                'game_id' => 20
            ]
        ];

        $cart = $this->cart->getUserCart(
            $allCarts,
            1
        );

        $this->assertCount(
            1,
            $cart
        );

        $this->assertEquals(
            10,
            $cart[0]['game_id']
        );
    }
}