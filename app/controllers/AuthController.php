<?php

declare(strict_types=1);

require_once base_path('app/models/PasswordReset.php');

class AuthController extends Controller
{
    public function login(): void
    {
        if (request_method() === 'POST') {
            remember_old_input();

            if (!validate_csrf()) {
                flash('error', 'Token CSRF inválido.');
                redirect('login.php');
            }

            $email = filter_var((string) post('email'), FILTER_VALIDATE_EMAIL);
            $password = trim((string) post('password'));

            if (!$email || $password === '') {
                flash('error', 'Completa email y contraseña válidos.');
                redirect('login.php');
            }

            if (!Auth::attempt($email, $password)) {
                flash('error', 'Credenciales incorrectas.');
                redirect('login.php');
            }

            clear_old_input();
            redirect('dashboard.php');
        }

        $this->render('auth/login', ['pageTitle' => 'Iniciar Sesión']);
    }

    public function forgotPassword(): void
    {
        if (request_method() === 'POST') {
            if (!validate_csrf()) {
                flash('error', 'Token CSRF inválido.');
                redirect('forgot-password.php');
            }

            $email = filter_var((string) post('email'), FILTER_VALIDATE_EMAIL);
            if (!$email) {
                flash('error', 'Email inválido.');
                redirect('forgot-password.php');
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $tokenHash = password_hash($token, PASSWORD_DEFAULT);
                $expiresAt = date('Y-m-d H:i:s', strtotime('+' . RESET_TOKEN_EXPIRY_MINUTES . ' minutes'));
                (new PasswordReset())->create((int) $user['id'], $tokenHash, $expiresAt);
                flash('success', 'Token de prueba generado: ' . $token . ' (usa este valor en reset-password.php).');
            } else {
                flash('success', 'Si el email existe, enviamos instrucciones de recuperación.');
            }

            redirect('forgot-password.php');
        }

        $this->render('auth/forgot-password', ['pageTitle' => 'Recuperar Contraseña']);
    }

    public function resetPassword(): void
    {
        if (request_method() === 'POST') {
            if (!validate_csrf()) {
                flash('error', 'Token CSRF inválido.');
                redirect('reset-password.php');
            }

            $token = trim((string) post('token'));
            $password = trim((string) post('password'));
            $confirm = trim((string) post('password_confirmation'));

            if ($token === '' || strlen($password) < 8 || $password !== $confirm) {
                flash('error', 'Verifica token y contraseña (mínimo 8 caracteres y confirmación válida).');
                redirect('reset-password.php');
            }

            $passwordResetModel = new PasswordReset();
            $record = $passwordResetModel->findValid($token);

            if (!$record) {
                flash('error', 'Token inválido o expirado.');
                redirect('reset-password.php');
            }

            $userModel = new User();
            $userModel->updatePassword((int) $record['user_id'], password_hash($password, PASSWORD_DEFAULT));
            $passwordResetModel->markAsUsed((int) $record['id']);

            flash('success', 'Contraseña actualizada. Inicia sesión.');
            redirect('login.php');
        }

        $this->render('auth/reset-password', ['pageTitle' => 'Restablecer Contraseña']);
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('login.php');
    }
}
