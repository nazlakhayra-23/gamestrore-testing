<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\UserModel;

class UserModelTest extends TestCase
{
    public function testUserModelStoresData(): void
    {
        $user = new UserModel(
            1,
            'user@mail.com',
            'hashed-password',
            'nazla'
        );

        $this->assertEquals(
            'user@mail.com',
            $user->getEmail()
        );

        $this->assertEquals(
            'nazla',
            $user->getUsername()
        );
    }

    public function testUserModelToArray(): void
    {
        $user = new UserModel(
            1,
            'user@mail.com',
            'hash',
            'nazla'
        );

        $array = $user->toArray();

        $this->assertArrayHasKey(
            'email',
            $array
        );

        $this->assertEquals(
            'user@mail.com',
            $array['email']
        );
    }

    public function testUserModelFromArray(): void
    {
        $data = [
            'id' => 1,
            'email' => 'user@mail.com',
            'password_hash' => 'hash',
            'username' => 'nazla',
            'created_at' => '2025-01-01 00:00:00'
        ];

        $user = UserModel::fromArray($data);

        $this->assertEquals(
            'nazla',
            $user->getUsername()
        );
    }
}