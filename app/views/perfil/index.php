<?php $active = 'perfil'; $pageTitle = 'Perfil'; require base_path('app/views/layouts/header.php'); ?>
<?php if ($error = flash('error')): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if ($success = flash('success')): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="content-card text-center">
            <img src="<?= e($student['avatar'] ?? 'https://i.pravatar.cc/120?img=32') ?>" class="rounded-circle mb-3" width="96" height="96" alt="avatar">
            <h5><?= e($user['name']) ?></h5>
            <p class="text-muted mb-1"><?= e($student['level_name'] ?? '') ?> · <?= e($student['group_name'] ?? '') ?></p>
            <p class="small text-muted"><?= e($user['email']) ?></p>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="content-card">
            <h5>Cambiar contraseña</h5>
            <form method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Actual</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nueva</label><input type="password" name="new_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Confirmar</label><input type="password" name="confirm_password" class="form-control" required></div>
                <button class="btn btn-gradient">Actualizar</button>
            </form>
        </div>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
