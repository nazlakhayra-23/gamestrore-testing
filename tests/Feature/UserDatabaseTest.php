<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

class UserDatabaseTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $db = Database::connect();
        $forge = Database::forge();

        // reset table biar bersih setiap test
        if ($db->tableExists('users')) {
            $forge->dropTable('users');
        }

        $fields = [
            'id' => [
                'type' => 'INTEGER',
                'auto_increment' => true,
            ],
            'email' => ['type' => 'TEXT'],
            'username' => ['type' => 'TEXT'],
            'password' => ['type' => 'TEXT'],
        ];

        $forge->addField($fields);
        $forge->addKey('id', true);
        $forge->createTable('users');
    }

    // ─────────────────────────────
    // INSERT TEST
    // ─────────────────────────────
    public function testInsertUser()
    {
        $db = Database::connect();

        $db->table('users')->insert([
            'email' => 'a@test.com',
            'username' => 'tester',
            'password' => '123'
        ]);

        $user = $db->table('users')
            ->where('email', 'a@test.com')
            ->get()
            ->getRowArray();

        $this->assertNotEmpty($user);
        $this->assertEquals('tester', $user['username']);
    }

    // ─────────────────────────────
    // UPDATE TEST
    // ─────────────────────────────
    public function testUpdateUser()
    {
        $db = Database::connect();

        $db->table('users')->insert([
            'email' => 'b@test.com',
            'username' => 'old',
            'password' => '123'
        ]);

        $db->table('users')
            ->where('email', 'b@test.com')
            ->update(['username' => 'new']);

        $user = $db->table('users')
            ->where('email', 'b@test.com')
            ->get()
            ->getRowArray();

        $this->assertEquals('new', $user['username']);
    }

    // ─────────────────────────────
    // DELETE TEST
    // ─────────────────────────────
    public function testDeleteUser()
    {
        $db = Database::connect();

        $db->table('users')->insert([
            'email' => 'c@test.com',
            'username' => 'delete',
            'password' => '123'
        ]);

        $db->table('users')
            ->where('email', 'c@test.com')
            ->delete();

        $user = $db->table('users')
            ->where('email', 'c@test.com')
            ->get()
            ->getRowArray();

        $this->assertNull($user);
    }
}