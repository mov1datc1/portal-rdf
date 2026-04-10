<?php require base_path('app/views/layouts/header.php'); ?>
<div class="auth-page">
    <div class="auth-card">
        <h1 class="h4 mb-3">Restablecer contraseña</h1>
        <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Token</label><input type="text" name="token" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Nueva contraseña</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Confirmar contraseña</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-gradient w-100">Actualizar contraseña</button>
        </form>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
