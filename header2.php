<?php 
// header2.php — Authenticated inner-app header (ballot, results, dossier pages)
// Synchronize the server clock to WIB for the entire app
date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/lang.php';
?>
<!DOCTYPE html>
<html lang="<?php echo current_lang(); ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polaris Vote System</title>
    <link rel="icon" type="image/png" sizes="any" href="/spk/LOGOSPK.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/spk/LOGOSPK.png">
    <meta name="theme-color" content="#0ea5e9">
    <link rel="manifest" href="/spk/manifest.json">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { brand: { 400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7' } } } }
        }
    </script>

    <script>
        // Theme initialization (Light/Dark only) — prevent FOUC
        (function () {
            const KEY = 'vh_theme_preference';
            try {
                const saved = localStorage.getItem(KEY);
                const isDark = saved ? saved === 'dark' : true; // default: dark
                document.documentElement.classList.toggle('dark', isDark);
            } catch (_) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;700&family=Inter:wght@300;400;600;700&family=Space+Mono&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; color: #0f172a; }
        .dark body, body.dark { background-color: #020617; color: #f1f5f9; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono   { font-family: 'Space Mono', monospace; }
        
        .bg-dot-pattern {
            background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
            background-size: 32px 32px;
        }
        .dark .bg-dot-pattern {
            background-image: radial-gradient(rgba(255,255,255,0.08) 1.5px, transparent 1.5px);
        }

        .reveal-pop   { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-below { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-active { opacity: 1; transform: translateY(0); }

        /* Language pill styles (same as header.php) */
        .lang-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 999px; font-size: 10px;
            font-weight: 800; letter-spacing: 0.15em; text-transform: uppercase;
            transition: all 0.25s ease; cursor: pointer; border: 1px solid transparent;
        }
        .lang-pill-active   { background: #0ea5e9; color: #fff; border-color: #0ea5e9; }
        .lang-pill-inactive { background: transparent; color: #64748b; border-color: #e2e8f0; }
        .dark .lang-pill-inactive { color: #94a3b8; border-color: rgba(255,255,255,0.12); }
    </style>
</head>
<body class="antialiased bg-slate-50 dark:bg-slate-950 transition-colors duration-500 bg-dot-pattern pt-28">

    <nav class="fixed top-0 w-full z-50 border-b border-slate-200/60 dark:border-white/10 bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-6 md:px-10 py-4 flex items-center justify-between gap-6">

            <!-- Logo / Brand -->
            <a href="ballot.php" class="flex items-center gap-2 shrink-0 group">
                <img src="/spk/LOGOSPK.png" alt="VOTE.HUB Logo"
                     style="height:96px; width:auto; object-fit:contain;
                            transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1);"
                     class="group-hover:scale-110"
                     onerror="this.style.display='none'">
            </a>

            <!-- Center Nav Pills -->
            <div class="hidden lg:flex items-center gap-2 p-1 rounded-full border border-slate-200 dark:border-white/10 bg-white dark:bg-slate-800/60 shadow-sm font-bold text-[10px] uppercase tracking-[0.22em] transition-colors duration-500">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                
                <a href="ballot.php" class="px-5 py-2 rounded-full transition-all <?php echo ($current_page == 'ballot.php' || $current_page == 'dossier.php') ? 'bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30' : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'; ?>">
                    <?php echo __t('nav_voting'); ?>
                </a>

                <a href="results.php" class="px-5 py-2 rounded-full transition-all <?php echo ($current_page == 'results.php') ? 'bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30' : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'; ?>">
                    <?php echo __t('nav_results'); ?>
                </a>

                <a href="stats.php" class="px-5 py-2 rounded-full transition-all <?php echo ($current_page == 'stats.php') ? 'bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30' : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'; ?>">
                    <?php echo current_lang() === 'id' ? 'Statistik' : 'Statistics'; ?>
                </a>

                <a href="#" class="px-5 py-2 rounded-full text-slate-300 dark:text-slate-600 cursor-not-allowed"><?php echo __t('nav_archives'); ?></a>
            </div>

            <!-- Right: Session + Lang + Logout -->
            <div class="flex items-center gap-3">

                <!-- Language Switcher -->
                <div class="flex items-center gap-1 p-1 rounded-full border border-slate-200 dark:border-white/10 bg-white/50 dark:bg-white/5 backdrop-blur-sm">
                    <a href="?lang=id" class="lang-pill <?php echo current_lang() === 'id' ? 'lang-pill-active' : 'lang-pill-inactive'; ?>">🇮🇩 ID</a>
                    <a href="?lang=en" class="lang-pill <?php echo current_lang() === 'en' ? 'lang-pill-active' : 'lang-pill-inactive'; ?>">🇬🇧 EN</a>
                </div>

                <!-- Theme Toggle (Light / Dark) -->
                <button id="theme-toggle" type="button"
                    title="Toggle theme"
                    class="w-10 h-10 flex items-center justify-center rounded-xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:border-blue-400 hover:text-blue-600 dark:hover:border-blue-400 dark:hover:text-blue-400 transition-all">
                    <!-- Moon: shown in light mode -->
                    <svg id="theme-icon-moon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                    </svg>
                    <!-- Sun: shown in dark mode -->
                    <svg id="theme-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                </button>

                <!-- Session ID -->
                <div class="text-right hidden sm:block border-l border-slate-200 dark:border-white/10 pl-4">
                    <p class="text-[9px] font-mono text-slate-400 uppercase tracking-widest mb-0.5">Session_ID</p>
                    <p class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-tight"><?php echo $_SESSION['voter_npm'] ?? 'GUEST'; ?></p>
                </div>

                <!-- Profile Link -->
                <a href="profile.php" title="Profile" class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20 hover:border-blue-400 dark:hover:border-blue-400 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </a>

                <!-- Logout -->
                <a href="logout.php" title="Logout" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-white/10 hover:border-red-400 hover:text-red-500 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </a>
            </div>
        </div>
    </nav>

    <!-- Private Access Code Unlock Bar -->
    <div class="max-w-xl mx-auto mb-8 reveal-pop pt-6 px-6">
        <form action="unlock_node.php" method="POST" class="relative group">
            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none text-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
            </div>
            <input type="text" name="kode_akses" placeholder="<?php echo __t('ballot_unlock_ph'); ?>" required
                class="w-full bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-white/10 text-slate-900 dark:text-white rounded-full py-4 pl-14 pr-32 font-mono text-[11px] font-bold uppercase tracking-[0.2em] outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all shadow-lg hover:shadow-xl placeholder:text-slate-400 dark:placeholder:text-slate-600">
            <button type="submit"
                class="absolute inset-y-2 right-2 px-7 bg-slate-900 dark:bg-blue-600 text-white rounded-full font-bold text-[10px] uppercase tracking-widest hover:bg-blue-600 dark:hover:bg-blue-500 transition-colors">
                <?php echo __t('ballot_unlock_btn'); ?>
            </button>
        </form>

        <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid_code'): ?>
            <p class="text-center font-mono text-[10px] text-red-500 uppercase tracking-widest mt-4 font-bold animate-pulse"><?php echo __t('ballot_err_invalid'); ?></p>
        <?php elseif(isset($_GET['error']) && $_GET['error'] == 'not_on_whitelist'): ?>
            <p class="text-center font-mono text-[10px] text-red-500 uppercase tracking-widest mt-4 font-bold animate-pulse"><?php echo __t('ballot_err_whitelist'); ?></p>
        <?php elseif(isset($_GET['error']) && $_GET['error'] == 'results_pending'): ?>
            <p class="text-center font-mono text-[10px] text-yellow-600 dark:text-yellow-400 uppercase tracking-widest mt-4 font-bold"><?php echo __t('ballot_err_pending'); ?></p>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add("reveal-active"); });
            }, { threshold: 0.1 });
            document.querySelectorAll(".reveal-pop, .reveal-below").forEach((el) => observer.observe(el));

            // --- Theme Toggler (Light / Dark only) ---
            const themeToggleBtn = document.getElementById('theme-toggle');
            const iconMoon       = document.getElementById('theme-icon-moon');
            const iconSun        = document.getElementById('theme-icon-sun');
            const THEME_KEY      = 'vh_theme_preference';

            function isDarkMode() {
                return document.documentElement.classList.contains('dark');
            }
            function applyTheme(dark) {
                document.documentElement.classList.toggle('dark', dark);
                try { localStorage.setItem(THEME_KEY, dark ? 'dark' : 'light'); } catch(_) {}
                iconMoon.classList.toggle('hidden', dark);
                iconSun.classList.toggle('hidden', !dark);
            }

            applyTheme(isDarkMode());

            themeToggleBtn.addEventListener('click', function () {
                applyTheme(!isDarkMode());
            });
        });
    </script>