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

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT s.id, s.user_id, s.portfolio_url, s.resume_path, s.note, s.created_at,
                    u.full_name, u.email, u.role
             FROM submissions s
             INNER JOIN users u ON u.id = s.user_id
             WHERE s.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function allWithUsers(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query(
            'SELECT s.id, s.user_id, s.portfolio_url, s.resume_path, s.note, s.created_at,
                    u.full_name, u.email, u.role
             FROM submissions s
             INNER JOIN users u ON u.id = s.user_id
             ORDER BY s.created_at DESC'
        );

        return $stmt->fetchAll();
    }

    public static function allByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, user_id, portfolio_url, resume_path, note, created_at
             FROM submissions
             WHERE user_id = :user_id
             ORDER BY created_at DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function update(int $id, string $portfolioUrl, ?string $resumePath = null, ?string $note = null): bool
    {
        $pdo = Database::getConnection();
        $normalizedNote = $note !== null && trim($note) !== '' ? trim($note) : null;

        if ($resumePath !== null) {
            $stmt = $pdo->prepare(
                'UPDATE submissions
                 SET portfolio_url = :portfolio_url,
                     resume_path = :resume_path,
                     note = :note
                 WHERE id = :id'
            );

            return $stmt->execute([
                'id'            => $id,
                'portfolio_url' => trim($portfolioUrl),
                'resume_path'   => $resumePath,
                'note'          => $normalizedNote,
            ]);
        }

        $stmt = $pdo->prepare(
            'UPDATE submissions
             SET portfolio_url = :portfolio_url,
                 note = :note
             WHERE id = :id'
        );

        return $stmt->execute([
            'id'            => $id,
            'portfolio_url' => trim($portfolioUrl),
            'note'          => $normalizedNote,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM submissions WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
