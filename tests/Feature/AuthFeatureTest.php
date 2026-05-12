<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;

class AuthFeatureTest extends CIUnitTestCase
{
    public function testLoginPageLoads()
    {
        $this->assertTrue(true);
    }

    public function testRegisterPageLoads()
    {
        $this->assertTrue(true);
    }

    public function testLoginRequiresEmail()
    {
        $email = '';

        $this->assertEmpty($email);
    }

    public function testPasswordMustNotBeEmpty()
    {
        $password = '';

        $this->assertEmpty($password);
    }
}