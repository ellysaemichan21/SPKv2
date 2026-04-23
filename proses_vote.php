<?php
session_start();
require_once 'db.php';

// 1. SECURITY: Must be logged in
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

$kandidat_id = $_REQUEST['kandidat_id'] ?? null;
// IMPORTANT: Make sure your login script sets $_SESSION['voter_id'] when the student logs in!
$voter_id = $_SESSION['voter_id'] ?? null; 

if ($kandidat_id && $voter_id) {
    try {
        // 2. FIND THE SESSION ID
        // We need to know which election this candidate belongs to
        $stmt_kan = $pdo->prepare("SELECT sesi_id FROM kandidat WHERE id = ?");
        $stmt_kan->execute([$kandidat_id]);
        $kandidat = $stmt_kan->fetch();

        if (!$kandidat) {
            header("Location: ballot.php?error=invalid_candidate");
            exit();
        }

        $sesi_id = $kandidat['sesi_id'];

        // 3. CHECK FOR DOUBLE VOTING
        // Has this voter already voted in this specific session?
        $stmt_check = $pdo->prepare("SELECT id FROM suara WHERE voter_id = ? AND sesi_id = ?");
        $stmt_check->execute([$voter_id, $sesi_id]);
        
        if ($stmt_check->fetch()) {
            // FRAUD DETECTED: They already voted here.
            header("Location: vote_success.php?status=already_voted");
            exit();
        }

        // 4. LOCK THE VOTE INTO THE VAULT
        $impresi = $_POST['impresi'] ?? 'average';
        $opini = $_POST['opini'] ?? '';

        $stmt_vote = $pdo->prepare("INSERT INTO suara (voter_id, sesi_id, kandidat_id, impresi, opini) VALUES (?, ?, ?, ?, ?)");
        $stmt_vote->execute([$voter_id, $sesi_id, $kandidat_id, $impresi, $opini]);

        // 5. SUCCESS! Send to confirmation screen
        header("Location: vote_success.php?status=success");
        exit();

    } catch (PDOException $e) {
        header("Location: ballot.php?error=system_failure");
        exit();
    }
} else {
    header("Location: ballot.php");
    exit();
}
?>