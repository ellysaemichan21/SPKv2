<?php
session_start();
require_once 'db.php';

// Security check
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ==========================================
    // 1. CATCH THE EVENT (SESSION) DATA & TIME GATES
    // ==========================================
    $judul_sesi = trim($_POST['judul_sesi'] ?? '');
    $deskripsi = trim($_POST['deskripsi_cerita'] ?? '');
    // 1. Capture the new fields from the form
    $tipe_akses = $_POST['tipe_akses'] ?? 'public';
    $kode_akses = null;

    // Only save a code if they actually chose Private
    if ($tipe_akses === 'private' && !empty($_POST['kode_akses'])) {
        // Force uppercase and remove spaces for a clean code (e.g. "my code" -> "MYCODE")
        $kode_akses = strtoupper(preg_replace('/\s+/', '', $_POST['kode_akses']));
    }
    
    // Catching the new Time Gates
    $waktu_mulai = $_POST['waktu_mulai'] ?? null;
    $waktu_selesai = $_POST['waktu_selesai'] ?? null;
    $rule_year = trim((string)($_POST['rule_year'] ?? ''));
    $rule_dept = trim((string)($_POST['rule_dept'] ?? ''));
    $rule_start = (int)($_POST['rule_start'] ?? 0);
    $rule_end = (int)($_POST['rule_end'] ?? 0);

    try {
        // Start Transaction
        $pdo->beginTransaction();

        // 2. Insert into the database
        $stmt_sesi = $pdo->prepare("
            INSERT INTO sesi_pemilihan 
            (judul_sesi, waktu_mulai, waktu_selesai, tipe_akses, kode_akses, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        $stmt_sesi->execute([
            $judul_sesi,
            $waktu_mulai,
            $waktu_selesai,
            $tipe_akses,
            $kode_akses
        ]);
        
        $sesi_id = $pdo->lastInsertId();

        // Keep the long description from request_session.php connected to the saved session.
        $stmt_desc = $pdo->prepare("UPDATE sesi_pemilihan SET deskripsi_cerita = ? WHERE id = ?");
        $stmt_desc->execute([$deskripsi, $sesi_id]);

        // If Private is selected and math rules are provided, auto-generate whitelist IDs.
        if ($tipe_akses === 'private' && $rule_year !== '' && $rule_dept !== '' && $rule_start > 0 && $rule_end >= $rule_start) {
            $normalized_year = str_pad(preg_replace('/\D/', '', $rule_year), 2, '0', STR_PAD_LEFT);
            $normalized_dept = str_pad(preg_replace('/\D/', '', $rule_dept), 5, '0', STR_PAD_LEFT);

            $stmt_whitelist = $pdo->prepare("INSERT IGNORE INTO voter_whitelist (sesi_id, voter_npm) VALUES (?, ?)");
            for ($i = $rule_start; $i <= $rule_end; $i++) {
                $seq = str_pad((string)$i, 3, '0', STR_PAD_LEFT);
                $generated_npm = $normalized_year . $normalized_dept . $seq;
                $stmt_whitelist->execute([$sesi_id, $generated_npm]);
            }
        }

        // ==========================================
        // 3. LOOP THROUGH AND INJECT THE CANDIDATES
        // ==========================================
        $kandidat_names = $_POST['nama_kandidat'] ?? [];
        $kandidat_taglines = $_POST['tagline_kandidat'] ?? [];
        $kandidat_visis = $_POST['visi_kandidat'] ?? [];
        $kandidat_misis = $_POST['misi_kandidat'] ?? [];
        
        $sql_kandidat = "INSERT INTO kandidat (sesi_id, nama_kandidat, tagline, foto, visi, misi) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_kandidat = $pdo->prepare($sql_kandidat);

        foreach ($kandidat_names as $index => $nama) {
            
            $tagline = $kandidat_taglines[$index] ?? '';
            $visi = $kandidat_visis[$index] ?? '';
            $misi = $kandidat_misis[$index] ?? '';
            $foto_name = null;

            // Handle the Photo
            if (isset($_FILES['foto_kandidat']['name'][$index]) && $_FILES['foto_kandidat']['error'][$index] === UPLOAD_ERR_OK) {
                
                $tmp_name = $_FILES['foto_kandidat']['tmp_name'][$index];
                $original_name = basename($_FILES['foto_kandidat']['name'][$index]);
                
                $foto_name = time() . '_' . $index . '_' . preg_replace("/[^a-zA-Z0-9.-]/", "_", $original_name); 
                
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
                
                $target_file = $target_dir . $foto_name;
                move_uploaded_file($tmp_name, $target_file);
            }

            // Inject candidate
            $stmt_kandidat->execute([$sesi_id, $nama, $tagline, $foto_name, $visi, $misi]);
        }

        // Commit to database
        $pdo->commit();

        header("Location: ballot.php?status=mega_event_submitted");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        // If it fails, print the error to help debug
        die("Error processing request: " . $e->getMessage());
    }
} else {
    header("Location: request_session.php");
    exit();
}
?>