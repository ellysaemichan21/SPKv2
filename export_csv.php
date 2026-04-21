<?php
session_start();
require_once 'db.php';

// Security: Only active Admins can download the Master Archive
if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

try {
    // Generate a professional filename
    $filename = "VOTE_HUB_MASTER_LEDGER_" . date('Ymd') . ".csv";
    $clear_after_export = isset($_GET['clear_audit']) && $_GET['clear_audit'] === '1';

    // PULL CLEAN DATA: Groups by event and candidate with vote counts
    $stmt_data = $pdo->prepare("
        SELECT 
            sp.id AS 'Session_ID',
            sp.judul_sesi AS 'Election_Event',
            k.nama_kandidat AS 'Candidate_Name',
            k.tagline AS 'Candidate_Tagline',
            (SELECT COUNT(id) FROM suara WHERE kandidat_id = k.id) AS 'Total_Votes_Received',
            sp.waktu_selesai AS 'Concluded_Date'
        FROM kandidat k
        JOIN sesi_pemilihan sp ON k.sesi_id = sp.id
        WHERE sp.status = 'completed'
        ORDER BY sp.waktu_selesai DESC, Total_Votes_Received DESC
    ");
    $stmt_data->execute();
    $rows = $stmt_data->fetchAll(PDO::FETCH_ASSOC);

    // Optional: clear completed historical audit data after snapshot is captured.
    if ($clear_after_export) {
        $stmt_ids = $pdo->prepare("SELECT id FROM sesi_pemilihan WHERE status = 'completed'");
        $stmt_ids->execute();
        $completed_ids = $stmt_ids->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($completed_ids)) {
            $pdo->beginTransaction();
            $placeholders = implode(',', array_fill(0, count($completed_ids), '?'));

            $stmt_del_votes = $pdo->prepare("DELETE FROM suara WHERE sesi_id IN ($placeholders)");
            $stmt_del_votes->execute($completed_ids);

            $stmt_del_candidates = $pdo->prepare("DELETE FROM kandidat WHERE sesi_id IN ($placeholders)");
            $stmt_del_candidates->execute($completed_ids);

            $stmt_del_whitelist = $pdo->prepare("DELETE FROM voter_whitelist WHERE sesi_id IN ($placeholders)");
            $stmt_del_whitelist->execute($completed_ids);

            $stmt_del_sessions = $pdo->prepare("DELETE FROM sesi_pemilihan WHERE id IN ($placeholders)");
            $stmt_del_sessions->execute($completed_ids);

            $pdo->commit();
        }
    }

    // Command the browser to download a CSV file
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');

    // Open memory stream
    $output = fopen('php://output', 'w');

    // Write headers that match your request for "Clear Data"
    fputcsv($output, array(
        'SESSION ID', 
        'ELECTION EVENT NAME', 
        'CANDIDATE NAME', 
        'TAGLINE', 
        'TOTAL VOTE COUNT', 
        'DATE CONCLUDED'
    ));

    // Inject the rows
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }

    fclose($output);
    exit();

} catch (PDOException $e) {
    die("EXPORT FAILURE: " . $e->getMessage());
}
?>