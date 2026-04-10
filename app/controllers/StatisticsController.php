<?php

declare(strict_types=1);

class StatisticsController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $stats = (new Statistics())->forStudent((int) $user['student_id']);
        $this->render('estadisticas/index', compact('user', 'stats'));
    }
}
