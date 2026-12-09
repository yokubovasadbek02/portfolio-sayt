<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Submission
{
    public static function create(int $userId, string $portfolioUrl, string $resumePath, ?string $note = null): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO submissions (user_id, portfolio_url, resume_path, note)
             VALUES (:user_id, :portfolio_url, :resume_path, :note)'
        );

        $stmt->execute([
            'user_id'       => $userId,
            'portfolio_url' => trim($portfolioUrl),
            'resume_path'   => $resumePath,
            'note'          => $note !== null && trim($note) !== '' ? trim($note) : null,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function allWithUsers(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT s.id, s.portfolio_url, s.resume_path, s.note, s.created_at,
                    u.full_name, u.email, u.role
             FROM submissions s
             INNER JOIN users u ON u.id = s.user_id
             ORDER BY s.created_at DESC'
        );

        return $stmt->fetchAll();
    }
}
