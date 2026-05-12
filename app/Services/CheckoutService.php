<?php

namespace App\Services;

class CheckoutService
{
    public function createTransactionId(): string
    {
        return 'TXN-' . strtoupper(uniqid());
    }

    public function createOrder(array $cart): array
    {
        return [
            'status'         => 'pending',
            'items'          => $cart,
            'transaction_id' => $this->createTransactionId(),
        ];
    }

    public function markAsPaid(array $order): array
    {
        $order['status'] = 'paid';
        return $order;
    }

    public function storePayment(array $order, float $amount): array
    {
        return [
            'transaction_id' => $order['transaction_id'],
            'amount'         => $amount,
            'stored_at'      => date('Y-m-d H:i:s'),
        ];
    }

    public function clearCartAfterCheckout(array $cart): array
    {
        return [];
    }

    /**
     * Add games from a *paid* order to the user library.
     * Prevents duplicates by checking existing IDs.
     */
    public function addOrderGamesToLibrary(array $library, array $order): array
    {
        if ($order['status'] !== 'paid') {
            return $library;
        }

        $existingIds = array_column($library, 'id');

        foreach ($order['items'] as $game) {
            if (!in_array($game['id'], $existingIds, true)) {
                $library[]     = $game;
                $existingIds[] = $game['id'];
            }
        }

        return $library;
    }

    /**
     * Cancel an order. Returns ['success' => bool, 'message' => string, 'order' => array].
     * Paid orders cannot be cancelled.
     */
    public function cancelOrder(array $order): array
    {
        if ($order['status'] === 'paid') {
            return ['success' => false, 'message' => 'Cannot cancel a paid order.'];
        }

        $order['status'] = 'cancelled';
        return ['success' => true, 'order' => $order, 'message' => 'Order cancelled.'];
    }
}