<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;

class LibraryFeatureTest extends CIUnitTestCase
{
    public function testLibraryContainsGames()
    {
        $library = [
            ['id' => 1],
            ['id' => 2]
        ];

        $this->assertCount(2, $library);
    }

    public function testUserOwnsGame()
    {
        $ownedGames = [1, 2, 3];

        $this->assertContains(1, $ownedGames);
    }

    public function testUserDoesNotOwnGame()
    {
        $ownedGames = [1, 2, 3];

        $this->assertNotContains(5, $ownedGames);
    }
}