<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/TasksController.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = base_uri();
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}

// Simple routing
switch (true) {
    case $path === '/' || $path === '/tasks':
        TasksController::index();
        break;

    case $path === '/tasks/new' && !is_post():
        TasksController::createForm();
        break;
    case $path === '/tasks' && is_post():
        TasksController::create();
        break;

    case preg_match('#^/tasks/(\d+)$#', $path, $m) === 1 && !is_post():
        TasksController::show((int)$m[1]);
        break;
    case preg_match('#^/tasks/(\d+)$#', $path, $m) === 1 && is_post():
        TasksController::update((int)$m[1]);
        break;

    case preg_match('#^/tasks/(\d+)/edit$#', $path, $m) === 1:
        TasksController::editForm((int)$m[1]);
        break;

    case preg_match('#^/tasks/(\d+)/delete$#', $path, $m) === 1 && is_post():
        TasksController::delete((int)$m[1]);
        break;

    case $path === '/login' && !is_post():
        AuthController::showLogin();
        break;
    case $path === '/login' && is_post():
        AuthController::login();
        break;

    case $path === '/register' && !is_post():
        AuthController::showRegister();
        break;
    case $path === '/register' && is_post():
        AuthController::register();
        break;

    case $path === '/logout':
        AuthController::logout();
        break;

    default:
        http_response_code(404);
        echo 'Not Found';
}
