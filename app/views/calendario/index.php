<?php $active = 'calendario'; $pageTitle = 'Calendario'; require base_path('app/views/layouts/header.php'); ?>
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Calendario · <?= e($month) ?></h4>
        <form method="get"><input type="month" name="month" value="<?= e($month) ?>" class="form-control" onchange="this.form.submit()"></form>
    </div>
    <div class="calendar-grid">
        <?php foreach ($events as $event): ?>
            <div class="calendar-item">
                <strong><?= e(date('d M H:i', strtotime($event['start_at']))) ?></strong>
                <div><?= e($event['title']) ?></div>
                <small class="text-muted"><?= e($event['event_type']) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
