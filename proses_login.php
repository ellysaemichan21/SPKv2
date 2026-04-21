<?php
session_start();
require_once 'db.php'; // Ensure your PDO connection is here

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Catch the data from the form
    $npm = trim($_POST['npm'] ?? '');
    $pin = trim($_POST['pin'] ?? '');

    // 2. Look for the student in the 'pengguna' table
    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE npm = ? LIMIT 1");
    $stmt->execute([$npm]);
    $voter = $stmt->fetch();

    if ($voter) {
        // Optional Security: Check if they are verified (if your system uses this)
        if ($voter['is_terverifikasi'] == 0) {
            header("Location: login.php?error=not_verified");
            exit();
        }

        // 3. Verify the PIN against the 'pin_kode' column
        if ($pin === $voter['pin_kode']) {
            
            // Success! Set session variables
            $_SESSION['status'] = 'authenticated';
            $_SESSION['voter_id'] = $voter['id'];
            $_SESSION['voter_npm'] = $voter['npm'];
            $_SESSION['has_voted'] = $voter['sudah_memilih'];

            // Send them to the voting terminal
            header("Location: ballot.php");
            exit();

        } else {
            // Wrong PIN
            header("Location: login.php?error=invalid_pin");
            exit();
        }
    } else {
        // NPM not found
        header("Location: login.php?error=not_found");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>