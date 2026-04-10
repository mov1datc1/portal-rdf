<?php

declare(strict_types=1);

class CalendarController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $month = $_GET['month'] ?? date('Y-m');
        $events = (new CalendarEvent())->monthly((int) $user['student_id'], $month);
        $this->render('calendario/index', compact('user', 'events', 'month'));
    }
}
