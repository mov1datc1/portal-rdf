<?php

declare(strict_types=1);

class Progress extends Model
{
    public function summary(int $studentId): array
    {
        $sql = 'SELECT
                COALESCE(ROUND(AVG(progress_percent), 0), 0) AS resource_progress,
                COALESCE(SUM(CASE WHEN completed_at IS NOT NULL THEN 1 ELSE 0 END), 0) AS completed_resources,
                COUNT(*) AS total_resources
            FROM student_resource_progress
            WHERE student_id = :student_id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $studentId]);
        $resources = $stmt->fetch() ?: [];

        $evalSql = 'SELECT COUNT(*) AS total,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) AS completed
            FROM student_evaluation_results
            WHERE student_id = :student_id';
        $evalStmt = $this->db->prepare($evalSql);
        $evalStmt->execute(['student_id' => $studentId]);
        $evaluations = $evalStmt->fetch() ?: [];

        return [
            'resource_progress' => (int) ($resources['resource_progress'] ?? 0),
            'completed_resources' => (int) ($resources['completed_resources'] ?? 0),
            'total_resources' => (int) ($resources['total_resources'] ?? 0),
            'evaluations_total' => (int) ($evaluations['total'] ?? 0),
            'evaluations_completed' => (int) ($evaluations['completed'] ?? 0),
        ];
    }
}
