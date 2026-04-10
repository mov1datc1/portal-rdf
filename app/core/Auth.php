<?php

declare(strict_types=1);

require_once base_path('app/models/User.php');
require_once base_path('app/models/Student.php');

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        $studentModel = new Student();
        $student = $studentModel->findByUserId((int) $user['id']);

        Session::regenerate();
        $_SESSION['auth_user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'student_id' => $student['id'] ?? null,
            'avatar' => $student['avatar'] ?? null,
        ];

        return true;
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            flash('error', 'Inicia sesión para continuar.');
            redirect('login.php');
        }
    }

    public static function logout(): void
    {
        Session::destroy();
    }
}
