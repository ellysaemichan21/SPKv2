<?php
// api_live.php — Real-time stats endpoint (returns JSON)
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once 'db.php';

$type = $_GET['type'] ?? 'session_counts';

if ($type === 'session_counts') {
    // Return live voter count per active session
    try {
        $stmt = $pdo->query("
            SELECT s.id, COUNT(DISTINCT ss.voter_npm) as voter_count
            FROM sesi_pemilihan s
            LEFT JOIN suara_saw ss ON ss.sesi_id = s.id
            WHERE s.status = 'active'
            GROUP BY s.id
        ");
        $data = [];
        while ($row = $stmt->fetch()) {
            $data[$row['id']] = (int)$row['voter_count'];
        }
        echo json_encode(['success' => true, 'counts' => $data, 'ts' => time()]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'counts' => []]);
    }
}

elseif ($type === 'global_stats') {
    // Return global platform stats
    try {
        $stats = [];

        $r = $pdo->query("SELECT COUNT(*) FROM pengguna"); 
        $stats['total_voters'] = (int)$r->fetchColumn();

        $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan");
        $stats['total_sessions'] = (int)$r->fetchColumn();

        $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan WHERE status = 'active'");
        $stats['active_sessions'] = (int)$r->fetchColumn();

        $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan WHERE status = 'completed'");
        $stats['completed_sessions'] = (int)$r->fetchColumn();

        $r = $pdo->query("SELECT COUNT(DISTINCT voter_npm) FROM suara_saw");
        $stats['total_votes_cast'] = (int)$r->fetchColumn();

        $r = $pdo->query("SELECT COUNT(*) FROM kandidat");
        $stats['total_candidates'] = (int)$r->fetchColumn();

        echo json_encode(['success' => true, 'stats' => $stats, 'ts' => time()]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'stats' => []]);
    }
}

elseif ($type === 'session_time') {
    // Return remaining time for a specific session
    $sesi_id = (int)($_GET['id'] ?? 0);
    try {
        $stmt = $pdo->prepare("SELECT waktu_selesai, status FROM sesi_pemilihan WHERE id = ?");
        $stmt->execute([$sesi_id]);
        $row = $stmt->fetch();
        if ($row) {
            $end = strtotime($row['waktu_selesai']);
            $now = time();
            echo json_encode([
                'success'    => true,
                'end_ts'     => $end,
                'now_ts'     => $now,
                'remaining'  => max(0, $end - $now),
                'status'     => $row['status'],
            ]);
        } else {
            echo json_encode(['success' => false]);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false]);
    }
}

else {
    echo json_encode(['error' => 'Unknown type']);
}
?>
