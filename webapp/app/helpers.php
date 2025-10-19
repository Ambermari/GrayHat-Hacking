<?php
declare(strict_types=1);

function base_uri(): string {
    if (defined('BASE_URI') && BASE_URI !== '') {
        return rtrim(BASE_URI, '/');
    }
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    return $dir === '/' ? '' : $dir;
}

function url(string $path): string {
    $prefix = base_uri();
    return $prefix . $path;
}

function is_post(): bool {
    return (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function set_flash(string $type, string $message): void {
    if (!isset($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    if (!isset($_SESSION['flash'][$type])) {
        $_SESSION['flash'][$type] = [];
    }
    $_SESSION['flash'][$type][] = $message;
}

function get_flashes(): array {
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function render(string $template, array $params = []): void {
    extract($params, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/views/' . $template . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/views/layout.php';
}
