<?php

declare(strict_types=1);

class CalendarEvent extends Model
{
    public function monthly(int $studentId, string $yearMonth): array
    {
        $stmt = $this->db->prepare('SELECT * FROM calendar_events WHERE student_id = :student_id AND DATE_FORMAT(start_at, "%Y-%m") = :year_month ORDER BY start_at ASC');
        $stmt->execute(['student_id' => $studentId, 'year_month' => $yearMonth]);
        return $stmt->fetchAll();
    }
}
