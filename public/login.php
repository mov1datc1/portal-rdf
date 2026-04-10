<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once base_path('app/controllers/AuthController.php');

if (Auth::check()) {
    redirect('dashboard.php');
}

(new AuthController())->login();
