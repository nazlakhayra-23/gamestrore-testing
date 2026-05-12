<?php

namespace App\Services;

class AdminService
{
    // ─────────────────────────────────────────────
    // ACCESS CONTROL
    // ─────────────────────────────────────────────

    public function canAccessDashboard(
        array $session
    ): bool {

        return !empty($session['logged_in'])
            && ($session['role'] ?? '') === 'admin';
    }

    // ─────────────────────────────────────────────
    // GAME CRUD
    // ─────────────────────────────────────────────

    public function addGame(
        array $games,
        array $game
    ): array {

        $games[] = $game;

        return $games;
    }

    public function deleteGame(
        array $games,
        int $gameId
    ): array {

        return array_values(array_filter(
            $games,
            fn($game) => $game['id'] !== $gameId
        ));
    }

    // ─────────────────────────────────────────────
    // CATEGORY
    // ─────────────────────────────────────────────

    public function addCategory(
        array $categories,
        string $category
    ): array {

        if (!in_array(
            $category,
            $categories,
            true
        )) {
            $categories[] = $category;
        }

        return $categories;
    }
}