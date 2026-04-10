<?php $active = 'dashboard'; $pageTitle = 'Dashboard'; require base_path('app/views/layouts/header.php'); ?>
<section class="hero-card mb-4">
    <h2>Bonjour, <?= e(explode(' ', $user['name'])[0]) ?> 👋</h2>
    <p>Tu nivel actual: <strong><?= e($student['level_name'] ?? '') ?></strong> · Grupo: <strong><?= e($student['group_name'] ?? '') ?></strong></p>
</section>
<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="metric-card"><span>Progreso</span><h3><?= e((string) $progress['resource_progress']) ?>%</h3></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Asistencia</span><h3><?= e((string) $stats['attendance_rate']) ?>%</h3></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Score</span><h3><?= e((string) $stats['general_score']) ?></h3></div></div>
    <div class="col-md-3"><div class="metric-card"><span>Racha</span><h3><?= e((string) $stats['active_streak']) ?> días</h3></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="content-card"><h5>Próximas clases</h5>
            <?php foreach ($upcomingClasses as $class): ?>
                <div class="item-row d-flex justify-content-between align-items-center">
                    <div><strong><?= e($class['title']) ?></strong><div class="text-muted small"><?= e(date('d/m H:i', strtotime($class['start_at']))) ?> · <?= e($class['teacher_name']) ?></div></div>
                    <a href="<?= e($class['meeting_url'] ?: '#') ?>" class="btn btn-sm btn-gradient">Entrar</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="content-card"><h5>Recursos recientes</h5>
            <?php foreach ($resources as $resource): ?>
                <div class="item-row"><strong><?= e($resource['title']) ?></strong><div class="text-muted small"><?= e($resource['resource_type']) ?> · <?= e($resource['category']) ?></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
