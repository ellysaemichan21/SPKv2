<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_dashboard.php");
    exit();
}

try {
    // Force the mission to start now by shifting start time to current server time.
    // Keep end time unchanged so existing duration/close logic still applies.
    $stmt = $pdo->prepare("
        UPDATE sesi_pemilihan
        SET status = 'active', waktu_mulai = NOW()
        WHERE id = ? AND status = 'active'
    ");
    $stmt->execute([$id]);
} catch (Exception $e) {
    // Silent fail and return to dashboard.
}

header("Location: admin_dashboard.php");
exit();
?>
