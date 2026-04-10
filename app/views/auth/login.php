<?php require base_path('app/views/layouts/header.php'); ?>
<div class="auth-page">
    <div class="auth-card">
        <img src="https://lesroisdufrancais.com/wp-content/uploads/2024/06/Copia-de-LogoFinal-01-scaled-1-300x169.webp" alt="Logo" class="mb-4 auth-logo">
        <h1 class="h4 mb-3">Iniciar sesión</h1>
        <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-gradient w-100">Ingresar</button>
        </form>
        <a href="<?= e(url('forgot-password.php')) ?>" class="small d-inline-block mt-3">¿Olvidaste tu contraseña?</a>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
