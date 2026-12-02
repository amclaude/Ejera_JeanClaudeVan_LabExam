<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    ob_start();
    require dirname(__DIR__, 2) . '/resources/views/' . $view . '.php';
    $content = ob_get_clean();

    require dirname(__DIR__, 2) . '/resources/views/layout.php';
}
