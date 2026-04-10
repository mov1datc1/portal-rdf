<?php

declare(strict_types=1);

class Resource extends Model
{
    public function recent(int $limit = 4): array
    {
        $stmt = $this->db->query('SELECT * FROM resources ORDER BY created_at DESC LIMIT ' . (int) $limit);
        return $stmt->fetchAll();
    }

    public function all(?string $type = null): array
    {
        if ($type) {
            $stmt = $this->db->prepare('SELECT * FROM resources WHERE resource_type = :type ORDER BY created_at DESC');
            $stmt->execute(['type' => $type]);
            return $stmt->fetchAll();
        }

        $stmt = $this->db->query('SELECT * FROM resources ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }
}
