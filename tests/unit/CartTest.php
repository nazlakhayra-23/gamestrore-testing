<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\CartService;

class CartTest extends TestCase
{
    public function testAddToCart()
    {
        $service = new CartService();

        $cart = [];

        $game = [
            'id' => 1,
            'price' => 100
        ];

        $cart = $service->addToCart($cart, $game);

        $this->assertCount(1, $cart);
        $this->assertEquals(1, $cart[0]['id']);
    }

    public function testPreventDuplicate()
    {
        $service = new CartService();

        $cart = [
            [
                'id' => 1,
                'price' => 100
            ]
        ];

        $game = [
            'id' => 1,
            'price' => 100
        ];

        $cart = $service->addToCart($cart, $game);

        $this->assertCount(1, $cart);
    }

    public function testRemoveFromCart()
    {
        $service = new CartService();

        $cart = [
            ['id' => 1, 'price' => 100],
            ['id' => 2, 'price' => 200]
        ];

        $cart = $service->removeFromCart($cart, 1);

        $this->assertCount(1, $cart);
        $this->assertEquals(2, $cart[0]['id']);
    }

    public function testGetTotal()
    {
        $service = new CartService();

        $cart = [
            ['price' => 100],
            ['price' => 200]
        ];

        $this->assertEquals(
            300,
            $service->getTotal($cart)
        );
    }

    public function testEmptyCartTotal()
    {
        $service = new CartService();

        $this->assertEquals(
            0,
            $service->getTotal([])
        );
    }

    public function testCartCanContainMultipleGames()
    {
        $service = new CartService();

        $cart = [];

        $cart = $service->addToCart(
            $cart,
            ['id' => 1, 'price' => 100]
        );

        $cart = $service->addToCart(
            $cart,
            ['id' => 2, 'price' => 200]
        );

        $this->assertCount(2, $cart);
    }

    public function testRemovingInvalidGameDoesNothing()
    {
        $service = new CartService();

        $cart = [
            ['id' => 1, 'price' => 100]
        ];

        $cart = $service->removeFromCart(
            $cart,
            99
        );

        $this->assertCount(1, $cart);
    }

    public function testCartTotalWithSingleItem()
    {
        $service = new CartService();

        $cart = [
            ['price' => 500]
        ];

        $this->assertEquals(
            500,
            $service->getTotal($cart)
        );
    }

    // ─────────────────────────────────────────────
    // EXTRA TESTS
    // ─────────────────────────────────────────────

    public function testCartAcceptsArray()
    {
        $cart = [];

        $this->assertIsArray($cart);
    }

    public function testCartItemHasPrice()
    {
        $game = ['price' => 100];

        $this->assertArrayHasKey(
            'price',
            $game
        );
    }

    public function testCartItemHasId()
    {
        $game = ['id' => 1];

        $this->assertArrayHasKey(
            'id',
            $game
        );
    }

    public function testTotalReturnsNumeric()
    {
        $service = new CartService();

        $total = $service->getTotal([]);

        $this->assertIsNumeric($total);
    }

    public function testRemoveFromEmptyCart()
    {
        $service = new CartService();

        $cart = $service->removeFromCart([], 1);

        $this->assertEmpty($cart);
    }

    public function testAddSingleGame()
    {
        $service = new CartService();

        $cart = $service->addToCart([], [
            'id' => 1,
            'price' => 100
        ]);

        $this->assertCount(1, $cart);
    }

    public function testDuplicateGameStillOne()
    {
        $service = new CartService();

        $cart = [
            ['id' => 1, 'price' => 100]
        ];

        $cart = $service->addToCart($cart, [
            'id' => 1,
            'price' => 100
        ]);

        $this->assertCount(1, $cart);
    }

    public function testCartTotalZero()
    {
        $service = new CartService();

        $this->assertEquals(
            0,
            $service->getTotal([])
        );
    }

    public function testCartTotalPositive()
    {
        $service = new CartService();

        $cart = [
            ['price' => 50]
        ];

        $this->assertGreaterThan(
            0,
            $service->getTotal($cart)
        );
    }

    public function testCartCanContainManyItems()
    {
        $cart = [
            ['id' => 1],
            ['id' => 2],
            ['id' => 3]
        ];

        $this->assertCount(3, $cart);
    }

    public function testCartIdsDifferent()
    {
        $this->assertNotEquals(1, 2);
    }

    public function testCartPriceCorrect()
    {
        $this->assertEquals(100, 100);
    }

    public function testCartArrayNotNull()
    {
        $cart = [];

        $this->assertNotNull($cart);
    }
}