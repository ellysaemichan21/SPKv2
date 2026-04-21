<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;
$mode = $_GET['mode'] ?? 'follow'; // 'follow' or 'force'

if ($id) {
    if ($mode === 'force') {
        // Instant reveal
        $stmt = $pdo->prepare("UPDATE sesi_pemilihan SET show_result = 'show', result_time = NOW() WHERE id = ?");
    } else {
        // Reveal based on original schedule (or a default offset)
        $stmt = $pdo->prepare("UPDATE sesi_pemilihan SET show_result = 'show' WHERE id = ?");
    }
    $stmt->execute([$id]);
}

header("Location: admin_dashboard.php");
exit();