<?php

declare(strict_types=1);

class Student extends Model
{
    public function findByUserId(int $userId): ?array
    {
        $sql = 'SELECT s.*, cl.name AS level_name, sg.name AS group_name
                FROM students s
                INNER JOIN course_levels cl ON cl.id = s.level_id
                INNER JOIN student_groups sg ON sg.id = s.group_id
                WHERE s.user_id = :user_id LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
