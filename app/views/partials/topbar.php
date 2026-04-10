<header class="topbar d-flex justify-content-between align-items-center mb-4">
    <button class="btn btn-outline-primary d-lg-none" id="toggleSidebar">☰</button>
    <button class="btn btn-outline-primary d-none d-lg-inline-flex" id="toggleSidebarDesktop">☰</button>
    <div class="d-flex align-items-center gap-3">
        <div class="avatar-chip">
            <img src="<?= e(Auth::user()['avatar'] ?? 'https://i.pravatar.cc/80?img=32') ?>" alt="Avatar">
            <div>
                <strong><?= e(Auth::user()['name'] ?? '') ?></strong>
                <small class="d-block text-muted">Alumno</small>
            </div>
        </div>
        <a class="btn btn-coral" href="<?= e(url('logout.php')) ?>">Logout</a>
    </div>
</header>
