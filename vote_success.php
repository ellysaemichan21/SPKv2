<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
$status = $_GET['status'] ?? 'success';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Status Otorisasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; color: #0f172a; font-family: 'Space Mono', monospace; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .bg-grid-light { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-grid-light min-h-screen flex items-center justify-center p-6 relative">
    
    <div class="absolute w-full max-w-lg h-[400px] bg-blue-100/50 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-white border border-slate-200 p-12 rounded-[3rem] text-center shadow-2xl">
        
        <?php if ($status === 'already_voted'): ?>
            <div class="w-20 h-20 bg-red-50 text-red-500 border-4 border-white shadow-lg rounded-2xl flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 mb-2">Akses <span class="text-red-500 italic">Ditolak.</span></h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-bold mb-6">Node Enkripsi Digunakan</p>
            <p class="text-[11px] text-slate-500 mb-10 leading-relaxed font-sans">
                Sistem mendeteksi bahwa identitas akademik Anda telah memberikan suara pada sesi pemilihan ini. Otorisasi ganda secara ketat dilarang oleh protokol keamanan.
            </p>
        <?php else: ?>
            <div class="w-20 h-20 bg-blue-50 text-blue-600 border-4 border-white shadow-lg rounded-2xl flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 mb-2">Otorisasi <span class="text-blue-600 italic">Sukses.</span></h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-bold mb-6">Data Enkripsi Diterima</p>
            <p class="text-[11px] text-slate-500 mb-10 leading-relaxed font-sans">
                Pilihan Anda telah dikunci secara permanen ke dalam vault database pusat. Terima kasih atas partisipasi Anda dalam menentukan masa depan.
            </p>
        <?php endif; ?>

        <a href="ballot.php" class="block w-full py-5 bg-slate-900 text-white rounded-2xl font-bold text-[10px] uppercase tracking-[0.4em] transition-all shadow-xl hover:shadow-blue-500/30 hover:-translate-y-1 hover:bg-blue-600">
            Kembali ke Terminal
        </a>
    </div>
</body>
</html>