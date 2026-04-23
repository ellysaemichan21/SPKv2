<?php
/**
 * process_vote.php — SAW (Simple Additive Weighting) Vote Processor
 * 
 * Criteria Weights:
 *   C1 - Visi & Misi          → 30%
 *   C2 - Kepemimpinan         → 25%
 *   C3 - Integritas           → 20%
 *   C4 - Komunikasi           → 15%
 *   C5 - Pengalaman Organisasi→ 10%
 * 
 * Formula: final_score = Σ (ci / max_value) * weight_i
 * Max value for each criterion = 5
 */

session_start();
require_once 'db.php';

// ─── SECURITY GATE ──────────────────────────────────────────
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ballot.php");
    exit();
}

// ─── CAPTURE INPUT ──────────────────────────────────────────
$kandidat_id = intval($_POST['kandidat_id'] ?? 0);
$voter_npm   = $_SESSION['voter_npm'] ?? null;
$voter_id    = $_SESSION['voter_id'] ?? null;

$c1 = intval($_POST['c1'] ?? 0);
$c2 = intval($_POST['c2'] ?? 0);
$c3 = intval($_POST['c3'] ?? 0);
$c4 = intval($_POST['c4'] ?? 0);
$c5 = intval($_POST['c5'] ?? 0);

// ─── VALIDATION ─────────────────────────────────────────────
if (!$kandidat_id || !$voter_npm || !$voter_id) {
    header("Location: ballot.php?error=invalid_data");
    exit();
}

// Ensure all scores are within valid range [1-5]
$scores = [$c1, $c2, $c3, $c4, $c5];
foreach ($scores as $score) {
    if ($score < 1 || $score > 5) {
        header("Location: ballot.php?error=invalid_score");
        exit();
    }
}

try {
    // ─── FIND THE SESSION ID ────────────────────────────────
    $stmt_kan = $pdo->prepare("SELECT sesi_id FROM kandidat WHERE id = ?");
    $stmt_kan->execute([$kandidat_id]);
    $kandidat = $stmt_kan->fetch();

    if (!$kandidat) {
        header("Location: ballot.php?error=invalid_candidate");
        exit();
    }

    $sesi_id = $kandidat['sesi_id'];

    // ─── DOUBLE VOTE CHECK (suara_saw table) ────────────────
    $stmt_check = $pdo->prepare("SELECT id FROM suara_saw WHERE voter_npm = ? AND sesi_id = ?");
    $stmt_check->execute([$voter_npm, $sesi_id]);

    if ($stmt_check->fetch()) {
        header("Location: vote_success.php?status=already_voted");
        exit();
    }

    // Also check legacy suara table to prevent cross-voting
    $stmt_check_legacy = $pdo->prepare("SELECT id FROM suara WHERE voter_id = ? AND sesi_id = ?");
    $stmt_check_legacy->execute([$voter_id, $sesi_id]);

    if ($stmt_check_legacy->fetch()) {
        header("Location: vote_success.php?status=already_voted");
        exit();
    }

    // ─── SAW CALCULATION ────────────────────────────────────
    // Define the maximum possible value for each criterion
    $max_value = 5;

    // Define weights (must sum to 100)
    $w1 = 30; // Visi & Misi
    $w2 = 25; // Kepemimpinan
    $w3 = 20; // Integritas
    $w4 = 15; // Komunikasi
    $w5 = 10; // Pengalaman Organisasi

    // Step 1: Normalize each score (divide by max)
    $c1_norm = $c1 / $max_value;
    $c2_norm = $c2 / $max_value;
    $c3_norm = $c3 / $max_value;
    $c4_norm = $c4 / $max_value;
    $c5_norm = $c5 / $max_value;

    // Step 2: Multiply normalized scores by their weights
    $c1_weighted = $c1_norm * $w1;
    $c2_weighted = $c2_norm * $w2;
    $c3_weighted = $c3_norm * $w3;
    $c4_weighted = $c4_norm * $w4;
    $c5_weighted = $c5_norm * $w5;

    // Step 3: Sum all weighted scores → final SAW score (out of 100)
    $final_saw_score = round($c1_weighted + $c2_weighted + $c3_weighted + $c4_weighted + $c5_weighted, 4);

    // ─── INSERT INTO suara_saw ──────────────────────────────
    $stmt_insert = $pdo->prepare("
        INSERT INTO suara_saw (voter_npm, sesi_id, kandidat_id, c1_score, c2_score, c3_score, c4_score, c5_score, final_saw_score)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt_insert->execute([
        $voter_npm,
        $sesi_id,
        $kandidat_id,
        $c1,
        $c2,
        $c3,
        $c4,
        $c5,
        $final_saw_score
    ]);

    // Also insert into legacy suara table for backward compatibility
    $stmt_legacy = $pdo->prepare("INSERT INTO suara (voter_id, sesi_id, kandidat_id, impresi, opini) VALUES (?, ?, ?, ?, ?)");
    $stmt_legacy->execute([$voter_id, $sesi_id, $kandidat_id, 'saw_evaluation', '']);

    // ─── SUCCESS ────────────────────────────────────────────
    header("Location: vote_success.php?status=success");
    exit();

} catch (PDOException $e) {
    // Log error for debugging (in production, use a proper logger)
    error_log("SAW Vote Error: " . $e->getMessage());
    header("Location: ballot.php?error=system_failure");
    exit();
}
?>
