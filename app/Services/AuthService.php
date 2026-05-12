<?php

namespace App\Services;

class AuthService
{
    /** In-memory user store for unit-test purposes. */
    private array $registeredEmails = [];

    // ── Login ─────────────────────────────────────────────────

    public function validateLogin(string $email, string $password): bool
    {
        if (empty($email) || empty($password)) {
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return true;
    }

    // ── Session ───────────────────────────────────────────────

    public function createSession(string $email): array
    {
        return [
            'logged_in' => true,
            'user'      => $email,
        ];
    }

    public function isSessionValid(array $session): bool
    {
        return !empty($session['logged_in']) && $session['logged_in'] === true;
    }

    public function logout(array $session): array
    {
        return ['logged_in' => false];
    }

    // ── Signup ────────────────────────────────────────────────

    public function signup(string $email, string $password, bool $agreeToTerms): array
    {
        if (!$agreeToTerms) {
            return ['success' => false, 'message' => 'You must agree to the terms.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
        }

        if (in_array($email, $this->registeredEmails, true)) {
            return ['success' => false, 'message' => 'Duplicate email: already registered.'];
        }

        $this->registeredEmails[] = $email;

        return ['success' => true, 'message' => 'Account created.'];
    }

    // ── Password ──────────────────────────────────────────────

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    // ── Roles ─────────────────────────────────────────────────

    public function getUserRole(string $email): string
    {
        $adminEmails = [
            'admin@gamestore.com',
            'superadmin@gamestore.com'
        ];

        if (in_array($email, $adminEmails, true)) {
            return 'admin';
        }

        return 'user';
    }
}