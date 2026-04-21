<?php
session_start();
require_once 'db.php';

// Security: Only admins can trigger this
if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // We are strictly targeting the NEW sesi_pemilihan table
        // We are changing the status to 'active' (NOT 'approved')
        $stmt = $pdo->prepare("UPDATE sesi_pemilihan SET status = 'active' WHERE id = ?");
        $stmt->execute([$id]);
        
    } catch (PDOException $e) {
        // If the database fails, STOP and scream the error to the screen
        die("<div style='background:black; color:red; padding:20px; font-family:monospace;'>
                <h2>SYSTEM FAILURE</h2>
                <p><strong>Error:</strong> " . $e->getMessage() . "</p>
             </div>");
    }
}

// If it works perfectly, send the Commander back to the dashboard
header("Location: admin_dashboard.php");
exit();
?>