<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['full_name'] ?? '';
    $identitas = $_POST['identity'] ?? '';
    $tagline = $_POST['tagline'] ?? '';
    $visi = $_POST['vision'] ?? '';
    $misi = $_POST['mission'] ?? '';
    $track = $_POST['track_record'] ?? '';
    $closing = $_POST['closing'] ?? '';
    
    // Default status is 'pending'
    $sql = "INSERT INTO pengajuan_sesi (nama_lengkap, identitas_akademik, tagline, visi, misi, track_record, kata_penutup, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nama, $identitas, $tagline, $visi, $misi, $track, $closing]);

    // Redirect the student back to the public node with a success message
    header("Location: ballot.php?status=proposal_submitted");
    exit();
}
?>