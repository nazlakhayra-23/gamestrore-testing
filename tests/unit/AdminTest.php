<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\AdminService;

/**
 * AdminTest
 *
 * ADMIN AUTHORIZATION & CRUD TESTING
 */
class AdminTest extends TestCase
{
    private AdminService $admin;

    protected function setUp(): void
    {
        $this->admin = new AdminService();
    }

    // ─────────────────────────────────────────────
    // ADMIN ACCESS
    // ─────────────────────────────────────────────

    public function testAdminCanAccessDashboard(): void
    {
        $session = [
            'logged_in' => true,
            'role' => 'admin'
        ];

        $this->assertTrue(
            $this->admin->canAccessDashboard($session)
        );
    }

    public function testUserCannotAccessAdminDashboard(): void
    {
        $session = [
            'logged_in' => true,
            'role' => 'user'
        ];

        $this->assertFalse(
            $this->admin->canAccessDashboard($session)
        );
    }

    public function testGuestCannotAccessAdminDashboard(): void
    {
        $session = [];

        $this->assertFalse(
            $this->admin->canAccessDashboard($session)
        );
    }

    public function testLoggedOutAdminCannotAccessDashboard(): void
    {
        $session = [
            'logged_in' => false,
            'role' => 'admin'
        ];

        $this->assertFalse(
            $this->admin->canAccessDashboard($session)
        );
    }

    // ─────────────────────────────────────────────
    // GAME CRUD
    // ─────────────────────────────────────────────

    public function testAdminCanAddGame(): void
    {
        $games = [];

        $game = [
            'id' => 1,
            'title' => 'Cyberpunk 2077'
        ];

        $games = $this->admin->addGame(
            $games,
            $game
        );

        $this->assertCount(1, $games);
    }

    public function testAddedGameContainsCorrectTitle(): void
    {
        $games = [];

        $game = [
            'id' => 1,
            'title' => 'GTA V'
        ];

        $games = $this->admin->addGame(
            $games,
            $game
        );

        $this->assertEquals(
            'GTA V',
            $games[0]['title']
        );
    }

    public function testAdminCanDeleteGame(): void
    {
        $games = [
            ['id' => 1],
            ['id' => 2]
        ];

        $games = $this->admin->deleteGame(
            $games,
            1
        );

        $this->assertCount(1, $games);

        $this->assertEquals(
            2,
            $games[0]['id']
        );
    }

    public function testDeleteNonExistingGameDoesNothing(): void
    {
        $games = [
            ['id' => 1]
        ];

        $games = $this->admin->deleteGame(
            $games,
            99
        );

        $this->assertCount(1, $games);
    }

    // ─────────────────────────────────────────────
    // CATEGORY
    // ─────────────────────────────────────────────

    public function testAdminCanAddCategory(): void
    {
        $categories = [];

        $categories = $this->admin->addCategory(
            $categories,
            'RPG'
        );

        $this->assertContains(
            'RPG',
            $categories
        );
    }

    public function testDuplicateCategoryPrevented(): void
    {
        $categories = ['RPG'];

        $categories = $this->admin->addCategory(
            $categories,
            'RPG'
        );

        $this->assertCount(1, $categories);
    }

    public function testMultipleCategoriesCanBeAdded(): void
    {
        $categories = [];

        $categories = $this->admin->addCategory(
            $categories,
            'RPG'
        );

        $categories = $this->admin->addCategory(
            $categories,
            'Action'
        );

        $this->assertCount(2, $categories);
    }
}