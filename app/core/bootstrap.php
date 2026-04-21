<?php
/**
 * Shared bootstrap for future migration.
 * Safe to include from any page/action.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

// Optional shared helpers can be loaded here over time.
