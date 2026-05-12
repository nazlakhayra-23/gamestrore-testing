<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;

/**
 * AuthTest
 *
 * USER AUTHENTICATION TESTING
 */
class AuthTest extends TestCase
{
    private AuthService $auth;

    protected function setUp(): void
    {
        $this->auth = new AuthService();
    }

    // ─────────────────────────────────────────────
    // LOGIN
    // ─────────────────────────────────────────────

    public function testValidLoginReturnsTrue(): void
    {
        $this->assertTrue(
            $this->auth->validateLogin(
                'user@mail.com',
                '123456'
            )
        );
    }

    public function testInvalidEmailReturnsFalse(): void
    {
        $this->assertFalse(
            $this->auth->validateLogin(
                'invalid-email',
                '123456'
            )
        );
    }

    public function testEmptyEmailReturnsFalse(): void
    {
        $this->assertFalse(
            $this->auth->validateLogin(
                '',
                '123456'
            )
        );
    }

    public function testEmptyPasswordReturnsFalse(): void
    {
        $this->assertFalse(
            $this->auth->validateLogin(
                'user@mail.com',
                ''
            )
        );
    }

    public function testBothFieldsEmptyReturnsFalse(): void
    {
        $this->assertFalse(
            $this->auth->validateLogin(
                '',
                ''
            )
        );
    }

    // ─────────────────────────────────────────────
    // SESSION
    // ─────────────────────────────────────────────

    public function testSessionCreatedAfterLogin(): void
    {
        $session = $this->auth->createSession(
            'user@mail.com'
        );

        $this->assertTrue(
            $session['logged_in']
        );
    }

    public function testSessionIsValid(): void
    {
        $session = [
            'logged_in' => true
        ];

        $this->assertTrue(
            $this->auth->isSessionValid($session)
        );
    }

    public function testSessionInvalidWhenLoggedOut(): void
    {
        $session = [
            'logged_in' => false
        ];

        $this->assertFalse(
            $this->auth->isSessionValid($session)
        );
    }

    public function testSessionInvalidWithoutLoggedInKey(): void
    {
        $session = [];

        $this->assertFalse(
            $this->auth->isSessionValid($session)
        );
    }

    public function testCreateSessionStoresUserEmail(): void
    {
        $session = $this->auth->createSession(
            'user@mail.com'
        );

        $this->assertEquals(
            'user@mail.com',
            $session['user']
        );
    }

    // ─────────────────────────────────────────────
    // LOGOUT
    // ─────────────────────────────────────────────

    public function testLogoutClearsSession(): void
    {
        $session = [
            'logged_in' => true
        ];

        $session = $this->auth->logout($session);

        $this->assertFalse(
            $session['logged_in']
        );
    }

    // ─────────────────────────────────────────────
    // SIGNUP
    // ─────────────────────────────────────────────

    public function testSignupSuccess(): void
    {
        $result = $this->auth->signup(
            'new@mail.com',
            '123456',
            true
        );

        $this->assertTrue(
            $result['success']
        );
    }

    public function testSignupFailsDuplicateEmail(): void
    {
        $this->auth->signup(
            'dup@mail.com',
            '123456',
            true
        );

        $result = $this->auth->signup(
            'dup@mail.com',
            '123456',
            true
        );

        $this->assertFalse(
            $result['success']
        );
    }

    public function testSignupFailsShortPassword(): void
    {
        $result = $this->auth->signup(
            'user@mail.com',
            '123',
            true
        );

        $this->assertFalse(
            $result['success']
        );
    }

    public function testSignupFailsWithoutAgreement(): void
    {
        $result = $this->auth->signup(
            'user@mail.com',
            '123456',
            false
        );

        $this->assertFalse(
            $result['success']
        );
    }

    public function testSignupFailsInvalidEmail(): void
    {
        $result = $this->auth->signup(
            'invalid-email',
            '123456',
            true
        );

        $this->assertFalse(
            $result['success']
        );
    }

    // ─────────────────────────────────────────────
    // PASSWORD
    // ─────────────────────────────────────────────

    public function testPasswordHashingWorks(): void
    {
        $hash = $this->auth->hashPassword(
            '123456'
        );

        $this->assertTrue(
            $this->auth->verifyPassword(
                '123456',
                $hash
            )
        );
    }

    public function testWrongPasswordFails(): void
    {
        $hash = $this->auth->hashPassword(
            '123456'
        );

        $this->assertFalse(
            $this->auth->verifyPassword(
                'wrong',
                $hash
            )
        );
    }

    // ─────────────────────────────────────────────
    // USER ROLE
    // ─────────────────────────────────────────────

    public function testNormalUserRoleDetected(): void
    {
        $role = $this->auth->getUserRole(
            'user@mail.com'
        );

        $this->assertEquals(
            'user',
            $role
        );
    }

    public function testUserCannotBecomeAdmin(): void
    {
        $role = $this->auth->getUserRole(
            'user@mail.com'
        );

        $this->assertNotEquals(
            'admin',
            $role
        );
    }

    public function testAdminRoleDetected(): void
    {
        $role = $this->auth->getUserRole(
            'admin@gamestore.com'
        );

        $this->assertEquals(
            'admin',
            $role
        );
    }

    public function testSuperAdminRoleDetected(): void
    {
        $role = $this->auth->getUserRole(
            'superadmin@gamestore.com'
        );

        $this->assertEquals(
            'admin',
            $role
        );
    }
}