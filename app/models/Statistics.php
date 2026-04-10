<?php

declare(strict_types=1);

class Statistics extends Model
{
    public function forStudent(int $studentId): array
    {
        $attendanceSql = 'SELECT
                COUNT(*) AS total_classes,
                SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) AS attended,
                ROUND((SUM(CASE WHEN status = "present" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 0) AS attendance_rate
            FROM student_attendance
            WHERE student_id = :student_id';

        $attendanceStmt = $this->db->prepare($attendanceSql);
        $attendanceStmt->execute(['student_id' => $studentId]);
        $attendance = $attendanceStmt->fetch() ?: [];

        $scoreSql = 'SELECT ROUND(AVG(score), 0) AS avg_score
            FROM student_evaluation_results
            WHERE student_id = :student_id AND status = "completed"';
        $scoreStmt = $this->db->prepare($scoreSql);
        $scoreStmt->execute(['student_id' => $studentId]);
        $score = $scoreStmt->fetch();

        return [
            'hours_study' => 42,
            'classes_completed' => (int) ($attendance['attended'] ?? 0),
            'attendance_rate' => (int) ($attendance['attendance_rate'] ?? 0),
            'general_score' => (int) ($score['avg_score'] ?? 0),
            'resources_reviewed' => 9,
            'active_streak' => 12,
        ];
    }
}
