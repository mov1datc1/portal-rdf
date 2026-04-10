<?php $active = 'estadisticas'; $pageTitle = 'Estadísticas'; require base_path('app/views/layouts/header.php'); ?>
<div class="row g-3">
    <?php foreach ($stats as $key => $value): ?>
        <div class="col-md-4">
            <div class="metric-card h-100">
                <span><?= e(ucwords(str_replace('_', ' ', $key))) ?></span>
                <h3><?= e((string) $value) ?></h3>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
