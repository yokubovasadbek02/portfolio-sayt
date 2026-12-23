<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_OPERATOR = 'operator';
    public const ROLE_USER = 'user';

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function fullName(): ?string
    {
        return $_SESSION['full_name'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['role'] ?? null;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id'        => self::id(),
            'full_name' => self::fullName(),
            'role'      => self::role(),
        ];
    }

    public static function hasRole(string|array $roles): bool
    {
        $currentRole = self::role();
        if ($currentRole === null) {
            return false;
        }

        $allowed = is_array($roles) ? $roles : [$roles];
        return in_array($currentRole, $allowed, true);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole(self::ROLE_ADMIN);
    }

    public static function isOperator(): bool
    {
        return self::hasRole(self::ROLE_OPERATOR);
    }

    public static function isUser(): bool
    {
        return self::hasRole(self::ROLE_USER);
    }

    public static function requireAuth(string $redirectTo = '/login'): void
    {
        if (!self::check()) {
            header('Location: ' . $redirectTo);
            exit;
        }
    }

    public static function requireRole(string|array $roles, string $redirectTo = '/'): void
    {
        self::requireAuth();

        if (!self::hasRole($roles)) {
            http_response_code(403);
            header('Location: ' . $redirectTo);
            exit;
        }
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        if (!is_string($sessionToken) || $sessionToken === '' || !is_string($token) || $token === '') {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }
}
