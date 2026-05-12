<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\AdminModel;

class AdminModelTest extends TestCase
{
    public function testAdminModelStoresData(): void
    {
        $admin = new AdminModel(
            1,
            'admin@gamestore.com'
        );

        $this->assertEquals(
            1,
            $admin->getId()
        );

        $this->assertEquals(
            'admin@gamestore.com',
            $admin->getEmail()
        );
    }

    public function testDefaultRoleIsAdmin(): void
    {
        $admin = new AdminModel(
            1,
            'admin@gamestore.com'
        );

        $this->assertEquals(
            'admin',
            $admin->getRole()
        );
    }

    public function testAdminModelToArray(): void
    {
        $admin = new AdminModel(
            1,
            'admin@gamestore.com'
        );

        $array = $admin->toArray();

        $this->assertArrayHasKey(
            'email',
            $array
        );

        $this->assertEquals(
            'admin',
            $array['role']
        );
    }
}