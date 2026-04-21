<?php 
// header2.php 
// Synchronize the server clock to WIB for the entire app
date_default_timezone_set('Asia/Jakarta');
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Portal Pemilihan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;700&family=Inter:wght@300;400;600;700&family=Space+Mono&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fdfdfd; color: #0f172a; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono { font-family: 'Space Mono', monospace; }
        
        .bg-dot-pattern {
            background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
            background-size: 32px 32px;
        }

        .reveal-pop { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="antialiased bg-dot-pattern pt-28">

    <nav class="fixed top-0 w-full z-50 border-b border-slate-200/60 bg-white/90 backdrop-blur-xl">
        <div class="max-w-7xl mx-auto px-6 md:px-10 py-5 flex items-center justify-between gap-6">
        <div class="flex items-center gap-4 shrink-0">
            <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl italic shadow-lg shadow-blue-200">U</div>
            <div class="leading-tight">
                <span class="block font-oswald text-lg tracking-widest uppercase">UNIVERSITY</span>
                <span class="block font-mono text-[10px] text-blue-600 font-bold uppercase tracking-[0.2em]">Election Authority</span>
            </div>
        </div>

        <div class="hidden lg:flex items-center gap-3 p-1 rounded-full border border-slate-200 bg-white shadow-sm font-bold text-[10px] uppercase tracking-[0.22em]">
            <?php 
                $current_page = basename($_SERVER['PHP_SELF']); 
            ?>
            
            <a href="ballot.php" class="px-5 py-2 rounded-full transition-all <?php echo ($current_page == 'ballot.php' || $current_page == 'dossier.php') ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'text-slate-500 hover:text-slate-900'; ?>">
                Pemilihan Umum
            </a>

            <a href="results.php" class="px-5 py-2 rounded-full transition-all <?php echo ($current_page == 'results.php') ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'text-slate-500 hover:text-slate-900'; ?>">
                Hasil Akhir
            </a>
            
            <a href="#" class="px-5 py-2 rounded-full text-slate-300 cursor-not-allowed">Archives</a>
        </div>

        <div class="flex items-center gap-4 border-l border-slate-200 pl-5 sm:pl-6">
            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-mono text-slate-400 uppercase tracking-widest mb-1">Session_ID</p>
                <p class="text-xs font-black text-slate-900 uppercase tracking-tight"><?php echo $_SESSION['voter_npm'] ?? 'GUEST_USER'; ?></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100/80 flex items-center justify-center text-slate-500 border border-slate-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto mb-16 reveal-pop pt-10">
        <form action="unlock_node.php" method="POST" class="relative group">
            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
            </div>
            <input type="text" name="kode_akses" placeholder="ENTER PRIVATE ACCESS CODE..." required
                class="w-full bg-white border-2 border-slate-200 text-slate-900 rounded-full py-5 pl-14 pr-36 font-mono text-[11px] font-bold uppercase tracking-[0.2em] outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-lg hover:shadow-xl">
            <button type="submit"
                class="absolute inset-y-2 right-2 px-8 bg-slate-900 text-white rounded-full font-bold text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-colors">
                Unlock
            </button>
        </form>

        <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid_code'): ?>
            <p class="text-center font-mono text-[10px] text-red-500 uppercase tracking-widest mt-4 font-bold animate-pulse">Error: Node Not Found or Access Denied.</p>
        <?php elseif(isset($_GET['error']) && $_GET['error'] == 'not_on_whitelist'): ?>
            <p class="text-center font-mono text-[10px] text-red-500 uppercase tracking-widest mt-4 font-bold animate-pulse">Access Denied: Your Identity is not cleared for this Private Node.</p>
        <?php elseif(isset($_GET['error']) && $_GET['error'] == 'results_pending'): ?>
            <p class="text-center font-mono text-[10px] text-yellow-600 uppercase tracking-widest mt-4 font-bold">Notice: Mission concluded, but results are awaiting Admin verification.</p>
        <?php endif; ?>
    </div>