<?php

declare(strict_types=1);

class ClassSession extends Model
{
    public function upcomingForStudent(int $studentId, int $limit = 5): array
    {
        $sql = 'SELECT cs.*, t.name AS teacher_name, sa.status AS attendance_status
                FROM class_sessions cs
                INNER JOIN teachers t ON t.id = cs.teacher_id
                LEFT JOIN student_attendance sa ON sa.class_session_id = cs.id AND sa.student_id = :student_id
                WHERE cs.start_at >= NOW()
                ORDER BY cs.start_at ASC
                LIMIT ' . (int) $limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);

        return $stmt->fetchAll();
    }

    public function allForStudent(int $studentId): array
    {
        $sql = 'SELECT cs.*, t.name AS teacher_name, sa.status AS attendance_status
                FROM class_sessions cs
                INNER JOIN teachers t ON t.id = cs.teacher_id
                LEFT JOIN student_attendance sa ON sa.class_session_id = cs.id AND sa.student_id = :student_id
                ORDER BY cs.start_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);

        return $stmt->fetchAll();
    }
}
