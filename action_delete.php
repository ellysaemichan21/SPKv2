<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Delete the event completely. 
    // The database will auto-delete candidates attached to this ID.
    $stmt = $pdo->prepare("DELETE FROM sesi_pemilihan WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: admin_dashboard.php");
exit();
?>