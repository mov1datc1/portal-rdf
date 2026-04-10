<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="https://lesroisdufrancais.com/wp-content/uploads/2024/06/Copia-de-LogoFinal-01-scaled-1-300x169.webp" alt="Les Rois Du Français" class="logo-img">
    </div>
    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('dashboard.php')) ?>">Dashboard</a>
        <a class="nav-link <?= $active === 'clases' ? 'active' : '' ?>" href="<?= e(url('clases.php')) ?>">Mis Clases</a>
        <a class="nav-link <?= $active === 'recursos' ? 'active' : '' ?>" href="<?= e(url('recursos.php')) ?>">Recursos</a>
        <a class="nav-link <?= $active === 'progreso' ? 'active' : '' ?>" href="<?= e(url('progreso.php')) ?>">Progreso</a>
        <a class="nav-link <?= $active === 'estadisticas' ? 'active' : '' ?>" href="<?= e(url('estadisticas.php')) ?>">Estadísticas</a>
        <a class="nav-link <?= $active === 'calendario' ? 'active' : '' ?>" href="<?= e(url('calendario.php')) ?>">Calendario</a>
        <a class="nav-link <?= $active === 'perfil' ? 'active' : '' ?>" href="<?= e(url('perfil.php')) ?>">Perfil</a>
    </nav>
</aside>
