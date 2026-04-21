<?php
session_start();
require_once 'db.php';

// Security Check
if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $judul_sesi = trim($_POST['judul_sesi'] ?? '');
    $deskripsi = trim($_POST['deskripsi_cerita'] ?? '');
    $waktu_mulai = $_POST['waktu_mulai'] ?? null;
    $waktu_selesai = $_POST['waktu_selesai'] ?? null;

    if ($id && $judul_sesi && $deskripsi) {
        try {
            // Update the data in the vault
            $sql = "UPDATE sesi_pemilihan 
                    SET judul_sesi = ?, deskripsi_cerita = ?, waktu_mulai = ?, waktu_selesai = ? 
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$judul_sesi, $deskripsi, $waktu_mulai, $waktu_selesai, $id]);

        } catch (PDOException $e) {
            die("SYSTEM FAILURE: " . $e->getMessage());
        }
    }
}

// Teleport the Admin back to the Command Dashboard
header("Location: admin_dashboard.php");
exit();
?>