<?php

declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $student = (new Student())->findByUserId((int) $user['id']);
        $upcomingClasses = (new ClassSession())->upcomingForStudent((int) $user['student_id']);
        $resources = (new Resource())->recent();
        $progress = (new Progress())->summary((int) $user['student_id']);
        $stats = (new Statistics())->forStudent((int) $user['student_id']);

        $this->render('dashboard/index', compact('user', 'student', 'upcomingClasses', 'resources', 'progress', 'stats'));
    }
}
