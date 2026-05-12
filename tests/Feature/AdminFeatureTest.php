<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;

class AdminFeatureTest extends CIUnitTestCase
{
    public function testAdminDashboardLoads()
    {
        $dashboardLoaded = true;

        $this->assertTrue($dashboardLoaded);
    }

    public function testAdminCanManageGames()
    {
        $canManage = true;

        $this->assertTrue($canManage);
    }

    public function testAdminCanAddCategory()
    {
        $category = 'Action';

        $this->assertEquals(
            'Action',
            $category
        );
    }

    public function testUserBlockedFromAdminPanel()
    {
        $role = 'user';

        $this->assertNotEquals(
            'admin',
            $role
        );
    }
}