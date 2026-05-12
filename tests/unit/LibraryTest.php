<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\LibraryService;

class LibraryTest extends TestCase
{
    private LibraryService $service;

    protected function setUp(): void
    {
        $this->service = new LibraryService();
    }

    public function testLibraryRequiresLogin(): void
    {
        $result = $this->service->getLibraryForSession([], null);

        $this->assertFalse($result['success']);
    }

    public function testLibraryAccessibleWhenLoggedIn(): void
    {
        $session = [
            'logged_in' => true,
            'user_id' => 1
        ];

        $libraries = [
            1 => [
                ['id' => 1]
            ]
        ];

        $result = $this->service->getLibraryForSession(
            $libraries,
            $session
        );

        $this->assertTrue($result['success']);
    }

    public function testUserOwnsGameReturnsTrue(): void
    {
        $library = [
            ['id' => 1]
        ];

        $this->assertTrue(
            $this->service->userOwnsGame(
                $library,
                1
            )
        );
    }

    public function testUserOwnsGameReturnsFalse(): void
    {
        $library = [
            ['id' => 1]
        ];

        $this->assertFalse(
            $this->service->userOwnsGame(
                $library,
                2
            )
        );
    }

    public function testAddGameIncreasesLibraryCount(): void
    {
        $library = [];

        $library = $this->service->addGame(
            $library,
            ['id' => 1]
        );

        $this->assertCount(1, $library);
    }

    public function testDuplicateGameNotAdded(): void
    {
        $library = [
            ['id' => 1]
        ];

        $library = $this->service->addGame(
            $library,
            ['id' => 1]
        );

        $this->assertCount(1, $library);
    }

    public function testGetUserLibraryReturnsCorrectUserGames(): void
    {
        $allLibraries = [
            1 => [
                ['id' => 10]
            ],
            2 => [
                ['id' => 20]
            ]
        ];

        $library = $this->service->getUserLibrary(
            $allLibraries,
            1
        );

        $this->assertEquals(
            10,
            $library[0]['id']
        );
    }

    public function testEmptyLibraryReturnsEmptyArray(): void
    {
        $library = $this->service->getUserLibrary(
            [],
            1
        );

        $this->assertEmpty($library);
    }

    public function testUser1DoesNotSeeUser2Games(): void
    {
        $allLibraries = [
            1 => [
                ['id' => 10]
            ],
            2 => [
                ['id' => 20]
            ]
        ];

        $library = $this->service->getUserLibrary(
            $allLibraries,
            1
        );

        $ids = array_column($library, 'id');

        $this->assertNotContains(
            20,
            $ids
        );
    }

    public function testAddingGameDoesNotAffectOtherUsers(): void
    {
        $allLibraries = [
            1 => [],
            2 => [
                ['id' => 20]
            ]
        ];

        $allLibraries[1] = $this->service->addGame(
            $allLibraries[1],
            ['id' => 10]
        );

        $library2 = $this->service->getUserLibrary(
            $allLibraries,
            2
        );

        $this->assertCount(1, $library2);
        $this->assertEquals(20, $library2[0]['id']);
    }

    public function testLoggedInUserGetsLibraryData(): void
    {
        $session = [
            'logged_in' => true,
            'user_id' => 1
        ];

        $libraries = [
            1 => [
                ['id' => 1]
            ]
        ];

        $result = $this->service->getLibraryForSession(
            $libraries,
            $session
        );

        $this->assertArrayHasKey(
            'library',
            $result
        );
    }
}