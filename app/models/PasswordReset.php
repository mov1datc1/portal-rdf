<?php

declare(strict_types=1);

class PasswordReset extends Model
{
    public function create(int $userId, string $tokenHash, string $expiresAt): bool
    {
        $stmt = $this->db->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at, created_at, updated_at) VALUES (:user_id, :token_hash, :expires_at, NOW(), NOW())');
        return $stmt->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
        ]);
    }

    public function findValid(string $token): ?array
    {
        $stmt = $this->db->query('SELECT pr.*, u.email FROM password_resets pr INNER JOIN users u ON u.id = pr.user_id WHERE pr.used_at IS NULL AND pr.expires_at > NOW() ORDER BY pr.id DESC');

        foreach ($stmt->fetchAll() as $row) {
            if (password_verify($token, $row['token_hash'])) {
                return $row;
            }
        }

        return null;
    }

    public function markAsUsed(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE password_resets SET used_at = NOW(), updated_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
