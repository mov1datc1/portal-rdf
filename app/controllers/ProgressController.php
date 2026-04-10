<?php

declare(strict_types=1);

class ProgressController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $student = (new Student())->findByUserId((int) $user['id']);
        $progress = (new Progress())->summary((int) $user['student_id']);
        $this->render('progreso/index', compact('user', 'student', 'progress'));
    }
}
