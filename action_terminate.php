<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Change status so it falls off the active grid and public ballot
    $stmt = $pdo->prepare("UPDATE sesi_pemilihan SET status = 'completed' WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: admin_dashboard.php");
exit();
?>