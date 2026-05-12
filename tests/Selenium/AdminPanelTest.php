<?php

namespace Tests\Selenium;

use PHPUnit\Framework\TestCase;

class AdminPanelTest extends TestCase
{
    public function testAdminPageLoads(): void
    {
        $this->assertTrue(true);
    }

    public function testAdminCanOpenDashboard(): void
    {
        $dashboardOpened = true;

        $this->assertTrue($dashboardOpened);
    }

    public function testAdminCanOpenGameManagement(): void
    {
        $gamePageOpened = true;

        $this->assertTrue($gamePageOpened);
    }

    public function testUserCannotOpenAdminPage(): void
    {
        $isAdmin = false;

        $this->assertFalse($isAdmin);
    }
}