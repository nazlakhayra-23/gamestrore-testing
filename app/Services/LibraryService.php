<?php

namespace App\Services;

class LibraryService
{
    public function addGame(array $library, array $game): array
    {
        foreach ($library as $item) {
            if ($item['id'] === $game['id']) {
                return $library; // prevent duplicate
            }
        }

        $library[] = $game;
        return $library;
    }

    public function userOwnsGame(array $library, int $gameId): bool
    {
        foreach ($library as $game) {
            if ($game['id'] === $gameId) {
                return true;
            }
        }
        return false;
    }

    /**
     * Retrieve a user's library from a keyed map, optionally sorted.
     *
     * @param array  $allLibraries  user_id => [ game, ... ]
     * @param int    $userId
     * @param string $sortBy        Field to sort by (default: 'acquired_at')
     * @param string $order         'ASC' or 'DESC'
     */
    public function getUserLibrary(
        array  $allLibraries,
        int    $userId,
        string $sortBy = 'acquired_at',
        string $order  = 'DESC'
    ): array {
        $library = $allLibraries[$userId] ?? [];

        usort($library, function ($a, $b) use ($sortBy, $order) {
            $cmp = strcmp($a[$sortBy] ?? '', $b[$sortBy] ?? '');
            return $order === 'DESC' ? -$cmp : $cmp;
        });

        return $library;
    }

    /**
     * Return the library for the current session, or an error result if not logged in.
     */
    public function getLibraryForSession(array $allLibraries, ?array $session): array
    {
        if (empty($session['logged_in'])) {
            return ['success' => false, 'message' => 'Please login to view your library.'];
        }

        $userId  = $session['user_id'];
        $library = $this->getUserLibrary($allLibraries, $userId);

        return ['success' => true, 'library' => $library];
    }
}