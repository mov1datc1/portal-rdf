<?php require base_path('app/views/layouts/header.php'); ?>
<div class="auth-page">
    <div class="auth-card">
        <h1 class="h4 mb-3">Recuperar contraseña</h1>
        <?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button class="btn btn-gradient w-100">Enviar instrucciones</button>
        </form>
        <a href="<?= e(url('login.php')) ?>" class="small d-inline-block mt-3">Volver a login</a>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
