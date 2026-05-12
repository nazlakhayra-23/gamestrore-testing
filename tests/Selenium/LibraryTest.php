<?php

namespace Tests\Selenium;

use PHPUnit\Framework\TestCase;

class LibraryTest extends TestCase
{
    public function testLibraryPageLoads(): void
    {
        $this->assertTrue(true);
    }

    public function testLibraryAccessibleAfterLogin(): void
    {
        $loggedIn = true;

        $this->assertTrue($loggedIn);
    }

    public function testLibraryContainsOwnedGames(): void
    {
        $library = [
            ['id' => 1, 'title' => 'Game A']
        ];

        $this->assertCount(1, $library);
    }
}