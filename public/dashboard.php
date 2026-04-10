<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once base_path('app/controllers/DashboardController.php');
(new DashboardController())->index();
