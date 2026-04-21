<?php
/**
 * Laravel-style bootstrap entry for this project.
 * Keeps compatibility with existing legacy PHP pages.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../db.php';

return [
    'name' => 'VOTE.HUB',
    'env' => 'local',
];
