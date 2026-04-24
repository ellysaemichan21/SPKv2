<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once __DIR__ . '/lang.php';
$status = $_GET['status'] ?? 'success';
?>
<!DOCTYPE html>
<html lang="<?php echo current_lang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | <?php echo current_lang() === 'id' ? 'Status Otorisasi' : 'Authorization Status'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Prevent dark mode FOUC
        (function () {
            const p = localStorage.getItem('vh_theme_preference') || 'system';
            const sys = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', (p === 'dark') || (p === 'system' && sys === 'dark'));
        })();
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .bg-grid-light {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .dark .bg-grid-light {
            background-image: radial-gradient(rgba(255,255,255,0.06) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 bg-grid-light min-h-screen flex items-center justify-center p-6 relative transition-colors duration-500">
    
    <div class="absolute w-full max-w-lg h-[400px] bg-blue-100/50 dark:bg-blue-900/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 p-12 rounded-[3rem] text-center shadow-2xl transition-colors duration-500">
        
        <?php if ($status === 'already_voted'): ?>
            <div class="w-20 h-20 bg-red-50 dark:bg-red-900/20 text-red-500 border-4 border-white dark:border-white/10 shadow-lg rounded-2xl flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 dark:text-white mb-2 transition-colors duration-500">
                <?php echo __t('vote_denied_title'); ?> <span class="text-red-500 italic"><?php echo __t('vote_denied_sub'); ?></span>
            </h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-bold mb-6 font-mono"><?php echo __t('vote_denied_tag'); ?></p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-10 leading-relaxed">
                <?php echo __t('vote_denied_desc'); ?>
            </p>
        <?php else: ?>
            <div class="w-20 h-20 bg-blue-50 dark:bg-blue-900/20 text-blue-600 border-4 border-white dark:border-white/10 shadow-lg rounded-2xl flex items-center justify-center mx-auto mb-8">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 dark:text-white mb-2 transition-colors duration-500">
                <?php echo __t('vote_success_title'); ?> <span class="text-blue-600 dark:text-blue-400 italic"><?php echo __t('vote_success_sub'); ?></span>
            </h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-bold mb-6 font-mono"><?php echo __t('vote_success_tag'); ?></p>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-10 leading-relaxed">
                <?php echo __t('vote_success_desc'); ?>
            </p>
        <?php endif; ?>

        <a href="ballot.php" class="block w-full py-5 bg-slate-900 dark:bg-blue-600 text-white rounded-2xl font-bold text-[10px] uppercase tracking-[0.4em] transition-all shadow-xl hover:shadow-blue-500/30 hover:-translate-y-1 hover:bg-blue-600 dark:hover:bg-blue-500">
            <?php echo __t('vote_back_btn'); ?>
        </a>
    </div>
</body>
</html>