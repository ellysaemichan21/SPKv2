<?php
session_start();
require_once 'db.php';

// Security: Only active Admins allowed
if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: admin_dashboard.php");
    exit();
}

// Fetch the existing data to pre-fill the form
$stmt = $pdo->prepare("SELECT * FROM sesi_pemilihan WHERE id = ?");
$stmt->execute([$id]);
$sesi = $stmt->fetch();

if (!$sesi) {
    header("Location: admin_dashboard.php");
    exit();
}

// Format the MySQL datetime so the HTML <input type="datetime-local"> can read it
$waktu_mulai_formatted = $sesi['waktu_mulai'] ? date('Y-m-d\TH:i', strtotime($sesi['waktu_mulai'])) : '';
$waktu_selesai_formatted = $sesi['waktu_selesai'] ? date('Y-m-d\TH:i', strtotime($sesi['waktu_selesai'])) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Edit Mission Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono { font-family: 'Space Mono', monospace; }
        .bg-grid { background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 30px 30px; }
        textarea::-webkit-scrollbar { width: 6px; }
        textarea::-webkit-scrollbar-track { background: transparent; }
        textarea::-webkit-scrollbar-thumb { background: #3b82f6; border-radius: 10px; }
    </style>
</head>
<body class="antialiased bg-grid min-h-screen pb-32">

    <nav class="border-b border-white/10 bg-black/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                <h1 class="font-oswald text-2xl uppercase tracking-widest">Surgical <span class="text-yellow-500 italic">Override.</span></h1>
            </div>
            <a href="admin_dashboard.php" class="font-mono text-[10px] text-slate-400 hover:text-white uppercase tracking-[0.2em] transition-colors">
                Abort & Return
            </a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 pt-12">
        <div class="mb-12">
            <span class="inline-block px-3 py-1 bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 rounded-md font-mono text-[8px] uppercase tracking-widest mb-3">Target Node: #<?php echo $sesi['id']; ?></span>
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-white">Modify <span class="text-blue-500 italic">Parameters.</span></h2>
        </div>

        <form action="action_update_session.php" method="POST" class="bg-black/40 border border-white/10 p-8 rounded-[2.5rem] shadow-2xl backdrop-blur-xl space-y-8">
            <input type="hidden" name="id" value="<?php echo $sesi['id']; ?>">

            <div class="space-y-6">
                <div class="group">
                    <label class="block text-[9px] text-slate-400 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-blue-400">Session Title</label>
                    <input type="text" name="judul_sesi" value="<?php echo htmlspecialchars($sesi['judul_sesi']); ?>" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-4 text-white outline-none focus:border-blue-500 transition-all font-bold text-lg">
                </div>

                <div class="group">
                    <label class="block text-[9px] text-slate-400 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-blue-400">Event Backstory</label>
                    <textarea name="deskripsi_cerita" rows="6" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-4 text-slate-300 outline-none focus:border-blue-500 transition-all resize-none"><?php echo htmlspecialchars($sesi['deskripsi_cerita']); ?></textarea>
                </div>

                <div class="grid md:grid-cols-2 gap-6 pt-4 border-t border-white/10">
                    <div class="group">
                        <label class="block text-[9px] text-slate-400 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-yellow-400">Start Time</label>
                        <input type="datetime-local" name="waktu_mulai" value="<?php echo $waktu_mulai_formatted; ?>" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white outline-none focus:border-yellow-500 transition-all">
                    </div>
                    <div class="group">
                        <label class="block text-[9px] text-slate-400 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-yellow-400">End Time</label>
                        <input type="datetime-local" name="waktu_selesai" value="<?php echo $waktu_selesai_formatted; ?>" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white outline-none focus:border-yellow-500 transition-all">
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-white/10">
                <button type="submit" class="w-full py-5 rounded-2xl bg-blue-600 text-white font-bold text-[11px] uppercase tracking-[0.5em] hover:bg-blue-500 transition-all shadow-[0_0_30px_rgba(37,99,235,0.3)]">
                    Save Modifications
                </button>
            </div>
        </form>
    </main>
</body>
</html>