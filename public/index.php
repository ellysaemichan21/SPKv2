<?php
/**
 * Front controller (Laravel-style) for gradual migration.
 * Safe legacy bridge: routes known paths to existing root PHP files.
 */

$app = require_once __DIR__ . '/../bootstrap/app.php';
$routes = require __DIR__ . '/../routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptName = '/' . ltrim(basename($_SERVER['SCRIPT_NAME'] ?? ''), '/');

// Prefer route by URI; fallback to direct script name.
$target = $routes[$uri] ?? ($routes[$scriptName] ?? null);

if ($target) {
    $file = realpath(__DIR__ . '/../' . $target);
    $root = realpath(__DIR__ . '/..');

    if ($file && $root && strpos($file, $root) === 0) {
        require $file;
        exit();
    }
}

http_response_code(404);
echo '404 Not Found';
