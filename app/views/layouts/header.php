<?php
$active = $active ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<?php if (Auth::check()): ?>
<div class="app-shell">
    <?php require base_path('app/views/partials/sidebar.php'); ?>
    <div class="app-main">
        <?php require base_path('app/views/partials/topbar.php'); ?>
        <main class="container-fluid py-4">
<?php endif; ?>
