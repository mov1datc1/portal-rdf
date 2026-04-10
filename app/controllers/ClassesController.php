<?php

declare(strict_types=1);

class ClassesController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $classes = (new ClassSession())->allForStudent((int) $user['student_id']);
        $this->render('clases/index', compact('user', 'classes'));
    }
}
