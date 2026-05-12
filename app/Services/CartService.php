<?php

namespace App\Services;

class CartService
{
    public function addToCart(array $cart, array $game): array
    {
        foreach ($cart as $item) {
            if ($item['id'] === $game['id']) {
                return $cart; // prevent duplicate
            }
        }

        $cart[] = $game;
        return $cart;
    }

    public function removeFromCart(array $cart, int $gameId): array
    {
        return array_values(array_filter($cart, fn($item) => $item['id'] !== $gameId));
    }

    public function getTotal(array $cart): float
    {
        return array_sum(array_column($cart, 'price'));
    }

    /**
     * Return the cart belonging to a specific user from a keyed map.
     *
     * @param array    $allCarts  Associative array: user_id => cart items
     * @param int      $userId
     * @return array
     */
    public function getUserCart(array $allCarts, int $userId): array
    {
        return $allCarts[$userId] ?? [];
    }
}