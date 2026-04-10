<?php

declare(strict_types=1);

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require base_path('app/views/' . $view . '.php');
    }
}
