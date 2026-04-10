<?php $active = 'progreso'; $pageTitle = 'Progreso'; require base_path('app/views/layouts/header.php'); ?>
<div class="content-card">
    <h4>Tu Progreso</h4>
    <p>Nivel: <strong><?= e($student['level_name'] ?? '') ?></strong></p>
    <div class="mb-3">
        <label class="form-label">Progreso general</label>
        <div class="progress" role="progressbar"><div class="progress-bar bg-primary" style="width: <?= (int) $progress['resource_progress'] ?>%"></div></div>
    </div>
    <ul>
        <li>Recursos completados: <?= e((string) $progress['completed_resources']) ?>/<?= e((string) $progress['total_resources']) ?></li>
        <li>Evaluaciones: <?= e((string) $progress['evaluations_completed']) ?>/<?= e((string) $progress['evaluations_total']) ?></li>
    </ul>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
