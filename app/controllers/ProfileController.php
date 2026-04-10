<?php

declare(strict_types=1);

class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $student = (new Student())->findByUserId((int) $user['id']);

        if (request_method() === 'POST') {
            if (!validate_csrf()) {
                flash('error', 'Token CSRF inválido.');
                redirect('perfil.php');
            }

            $current = trim((string) post('current_password'));
            $new = trim((string) post('new_password'));
            $confirm = trim((string) post('confirm_password'));

            $userModel = new User();
            $dbUser = $userModel->findById((int) $user['id']);

            if (!$dbUser || !password_verify($current, $dbUser['password_hash'])) {
                flash('error', 'Contraseña actual incorrecta.');
            } elseif (strlen($new) < 8 || $new !== $confirm) {
                flash('error', 'La nueva contraseña no es válida o no coincide.');
            } else {
                $userModel->updatePassword((int) $user['id'], password_hash($new, PASSWORD_DEFAULT));
                flash('success', 'Contraseña actualizada correctamente.');
            }

            redirect('perfil.php');
        }

        $this->render('perfil/index', compact('user', 'student'));
    }
}
