<?php

declare(strict_types=1);

class ResourcesController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $user = Auth::user();
        $type = isset($_GET['type']) ? trim((string) $_GET['type']) : null;
        $allowed = ['pdf', 'video', 'audio', 'link'];
        $type = in_array($type, $allowed, true) ? $type : null;

        $resources = (new Resource())->all($type);
        $this->render('recursos/index', compact('user', 'resources', 'type'));
    }
}
