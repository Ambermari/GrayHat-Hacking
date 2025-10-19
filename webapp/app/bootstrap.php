<?php
declare(strict_types=1);

require __DIR__ . '/config.php';

// Start secure session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name(SESSION_NAME);
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

// Set default timezone
if (!ini_get('date.timezone')) {
    date_default_timezone_set('UTC');
}

require __DIR__ . '/helpers.php';
require __DIR__ . '/csrf.php';
require __DIR__ . '/db.php';
