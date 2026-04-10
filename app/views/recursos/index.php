<?php $active = 'recursos'; $pageTitle = 'Recursos'; require base_path('app/views/layouts/header.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Biblioteca de Recursos</h4>
    <form method="get" class="d-flex gap-2">
        <select name="type" class="form-select">
            <option value="">Todos</option>
            <?php foreach (['pdf', 'video', 'audio', 'link'] as $opt): ?>
                <option value="<?= $opt ?>" <?= $type === $opt ? 'selected' : '' ?>><?= strtoupper($opt) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-gradient">Filtrar</button>
    </form>
</div>
<div class="row g-3">
    <?php foreach ($resources as $resource): ?>
        <div class="col-md-6 col-xl-4">
            <div class="content-card h-100">
                <span class="badge text-bg-light"><?= e(strtoupper($resource['resource_type'])) ?></span>
                <h6 class="mt-2"><?= e($resource['title']) ?></h6>
                <p class="small text-muted"><?= e($resource['description']) ?></p>
                <a class="btn btn-sm btn-outline-primary" target="_blank" href="<?= e($resource['resource_url']) ?>">Abrir recurso</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require base_path('app/views/layouts/footer.php'); ?>
