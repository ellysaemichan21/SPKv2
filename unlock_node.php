<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_akses = trim($_POST['kode_akses'] ?? '');
    $normalized_code = strtoupper(preg_replace('/\s+/', '', $kode_akses));

    if (!empty($normalized_code)) {
        // Match codes safely even if user types lowercase or extra spaces.
        $stmt = $pdo->prepare("SELECT id, status, show_result FROM sesi_pemilihan WHERE UPPER(REPLACE(kode_akses, ' ', '')) = ?");
        $stmt->execute([$normalized_code]);
        $room = $stmt->fetch();

        if ($room) {
            // Give the user a temporary "Security Badge" in their session to enter this specific private room
            if (!isset($_SESSION['unlocked_nodes'])) {
                $_SESSION['unlocked_nodes'] = [];
            }
            if (!in_array($room['id'], $_SESSION['unlocked_nodes'])) {
                $_SESSION['unlocked_nodes'][] = $room['id'];
            }

            // Route them based on the room's current timeline
            if ($room['status'] === 'active') {
                header("Location: dossier.php?event_id=" . $room['id']);
                exit();
            } elseif ($room['status'] === 'completed' && $room['show_result'] === 'show') {
                // If it's done and results are published, send them to results and scroll to it
                header("Location: results.php?highlight=" . $room['id']);
                exit();
            } else {
                // Room is completed but Admin hasn't clicked "Force Show" yet
                header("Location: ballot.php?error=results_pending");
                exit();
            }
        }
    }
    // If the code is wrong or empty
    header("Location: ballot.php?error=invalid_code");
    exit();
}

header("Location: ballot.php");
exit();