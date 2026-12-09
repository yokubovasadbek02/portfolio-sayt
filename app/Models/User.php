<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => trim($email)]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT id, full_name, email, role, phone, created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function create(string $fullName, string $email, string $password, string $role = 'user', ?string $phone = null): int
    {
        $pdo = Database::getConnection();
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            'INSERT INTO users (full_name, email, password_hash, role, phone)
             VALUES (:full_name, :email, :password_hash, :role, :phone)'
        );

        $stmt->execute([
            'full_name'     => trim($fullName),
            'email'         => trim($email),
            'password_hash' => $passwordHash,
            'role'          => $role,
            'phone'         => $phone ? trim($phone) : null,
        ]);

        return (int) $pdo->lastInsertId();
    }
}