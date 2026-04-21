<?php
/**
 * Laravel-style route table (legacy bridge).
 * Keys are URI paths, values are legacy PHP entry files.
 */
return [
    '/' => 'index.php',
    '/index.php' => 'index.php',
    '/login' => 'login.php',
    '/login.php' => 'login.php',
    '/ballot' => 'ballot.php',
    '/ballot.php' => 'ballot.php',
    '/results' => 'results.php',
    '/results.php' => 'results.php',
    '/request-session' => 'request_session.php',
    '/request_session.php' => 'request_session.php',
];
