<?php $active = 'clases'; $pageTitle = 'Mis Clases'; require base_path('app/views/layouts/header.php'); ?>
<div class="content-card">
    <h4>Mis Clases</h4>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Clase</th><th>Fecha</th><th>Profesor</th><th>Tipo</th><th>Asistencia</th><th>Acción</th></tr></thead>
            <tbody>
            <?php foreach ($classes as $class): ?>
                <tr>
                    <td><?= e($class['title']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($class['start_at']))) ?></td>
                    <td><?= e($class['teacher_name']) ?></td>
                    <td><?= e($class['session_type']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= e($class['attendance_status'] ?? 'pendiente') ?></span></td>
                    <td>
                        <?php if (!empty($class['meeting_url'])): ?><a class="btn btn-sm btn-gradient" href="<?= e($class['meeting_url']) ?>">Entrar</a><?php endif; ?>
                        <?php if (!empty($class['recording_url'])): ?><a class="btn btn-sm btn-outline-primary" href="<?= e($class['recording_url']) ?>">Ver grabación</a><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
