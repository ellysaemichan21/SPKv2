<?php
// header.php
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
    
    <meta name="description" content="VOTE.HUB — Platform pemungutan suara digital terverifikasi berbasis SAW.">
    <meta name="theme-color" content="#0ea5e9">
    <link rel="manifest" href="/spk/manifest.json">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { 400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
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

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&family=Oswald:wght@300;500;700&family=Space+Mono&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono-spaced { font-family: 'Space Mono', monospace; }

        .bg-dot-pattern {
            background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
            background-size: 32px 32px;
        }
        
        /* Reveal Animations */
        .reveal-up    { opacity: 0; transform: translateY(40px);  transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-left  { opacity: 0; transform: translateX(-40px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-right { opacity: 0; transform: translateX(40px);  transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-below { opacity: 0; transform: translateY(30px);  transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-pop   { opacity: 0; transform: translateY(20px);  transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-active { opacity: 1; transform: translate(0, 0); }
        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }

        /* Nav link hover underline */
        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 1px;
            bottom: -4px; left: 0; background-color: currentColor;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        /* Language switcher pill */
        .lang-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 5px 12px; border-radius: 999px; font-size: 10px;
            font-weight: 800; letter-spacing: 0.15em; text-transform: uppercase;
            transition: all 0.25s ease; cursor: pointer; border: 1px solid transparent;
        }
        .lang-pill:hover { transform: translateY(-1px); }
        .lang-pill-active {
            background: #0ea5e9; color: #fff; border-color: #0ea5e9;
        }
        .lang-pill-inactive {
            background: transparent; color: #64748b;
            border-color: #e2e8f0;
        }
        .dark .lang-pill-inactive {
            color: #94a3b8; border-color: rgba(255,255,255,0.12);
        }
        .dark .lang-pill-inactive:hover {
            border-color: rgba(255,255,255,0.3); color: #fff;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-white antialiased selection:bg-brand-500 selection:text-white transition-colors duration-500">

    <!-- ═══════════════════════════════════════
         LOADING SCREEN
    ═══════════════════════════════════════ -->
    <div id="spk-loader" style="
        position: fixed; inset: 0; z-index: 99999;
        background: #000;
        display: flex; align-items: center; justify-content: center;
        transition: opacity 0.8s ease, visibility 0.8s ease;
    ">
        <video id="spk-loader-video"
            autoplay muted playsinline
            style="max-width:100%; max-height:100%; width:100%; height:100%; object-fit:cover;"
        >
            <source src="/spk/LOGOSPK.mp4" type="video/mp4">
        </video>
    </div>
    <script>
        (function () {
            var loader = document.getElementById('spk-loader');
            var vid    = document.getElementById('spk-loader-video');
            var SESSION_KEY = 'spk_intro_seen';

            function hideLoader(instant) {
                if (instant) {
                    // No transition — remove immediately so there is zero flicker
                    loader.remove();
                    return;
                }
                loader.style.opacity    = '0';
                loader.style.visibility = 'hidden';
                setTimeout(function () { loader.remove(); }, 900);
            }

            // ── Already seen this session? Skip immediately ──
            try {
                if (sessionStorage.getItem(SESSION_KEY)) {
                    hideLoader(true);   // instant, no video at all
                    return;
                }
            } catch (_) {}

            // ── First visit: play the video, then mark session ──
            function onVideoFinished() {
                try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
                hideLoader(false);  // smooth fade-out
            }

            vid.addEventListener('ended', onVideoFinished);

            // Safety fallback: hide after 8 s even if video stalls
            var fallback = setTimeout(onVideoFinished, 8000);

            // If video can't load at all, dismiss instantly & mark session
            vid.addEventListener('error', function () {
                clearTimeout(fallback);
                try { sessionStorage.setItem(SESSION_KEY, '1'); } catch (_) {}
                hideLoader(true);
            });
        })();
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- Reveal Observer ---
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add("reveal-active"); });
            }, { threshold: 0.1, rootMargin: "0px 0px -50px 0px" });
            document.querySelectorAll(".reveal-up, .reveal-left, .reveal-right, .reveal-below, .reveal-pop").forEach((el) => observer.observe(el));

            // --- Smart Navbar Scroll ---
            const navbar = document.getElementById('smart-navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.remove('py-8', 'bg-transparent');
                    navbar.classList.add('py-4', 'bg-white/90', 'dark:bg-black/90', 'backdrop-blur-md', 'border-b', 'border-slate-200', 'dark:border-white/10', 'shadow-sm');
                } else {
                    navbar.classList.add('py-8', 'bg-transparent');
                    navbar.classList.remove('py-4', 'bg-white/90', 'dark:bg-black/90', 'backdrop-blur-md', 'border-b', 'border-slate-200', 'dark:border-white/10', 'shadow-sm');
                }
            });

            // --- Theme Toggler (Light / Dark only) ---
            const themeToggleBtn   = document.getElementById('theme-toggle');
            const iconMoon         = document.getElementById('theme-icon-moon');
            const iconSun          = document.getElementById('theme-icon-sun');
            const THEME_KEY        = 'vh_theme_preference';

            function isDarkMode() {
                return document.documentElement.classList.contains('dark');
            }
            function applyTheme(dark) {
                document.documentElement.classList.toggle('dark', dark);
                try { localStorage.setItem(THEME_KEY, dark ? 'dark' : 'light'); } catch(_) {}
                // Show moon when light (click → go dark), sun when dark (click → go light)
                iconMoon.classList.toggle('hidden', dark);
                iconSun.classList.toggle('hidden', !dark);
            }

            // Init icons from current state
            applyTheme(isDarkMode());

            themeToggleBtn.addEventListener('click', function () {
                applyTheme(!isDarkMode());
            });
        });
    </script>

    <nav id="smart-navbar" class="fixed top-0 w-full z-50 transition-all duration-500 ease-in-out py-8 bg-transparent px-6 md:px-12 flex justify-between items-center">
        
        <a href="index.php" class="flex items-center gap-2 group">
            <img src="/spk/LOGOSPK.png" alt="VOTE.HUB Logo"
                 style="height:96px; width:auto; object-fit:contain;
                        transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1), filter 0.3s ease;"
                 class="group-hover:scale-110"
                 onerror="this.style.display='none'">
        </a>

        <div class="hidden md:flex items-center gap-10 font-bold text-[10px] text-slate-500 dark:text-slate-300 uppercase tracking-[0.2em]">
            <a href="index.php"   class="nav-link hover:text-slate-900 dark:hover:text-white transition-colors"><?php echo __t('nav_home'); ?></a>
            <a href="panduan.php" class="nav-link hover:text-slate-900 dark:hover:text-white transition-colors"><?php echo __t('nav_how_it_works'); ?></a>
            <div class="flex items-center gap-2 text-brand-500 dark:text-brand-400 ml-4 border-l border-slate-300 dark:border-white/20 pl-6">
                <span class="w-1.5 h-1.5 bg-brand-500 dark:bg-brand-400 rounded-full animate-pulse"></span>
                <?php echo __t('nav_node_active'); ?>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <!-- Language Switcher -->
            <div class="flex items-center gap-1 p-1 rounded-full border border-slate-200 dark:border-white/10 bg-white/50 dark:bg-white/5 backdrop-blur-sm">
                <a href="?lang=id" class="lang-pill <?php echo current_lang() === 'id' ? 'lang-pill-active' : 'lang-pill-inactive'; ?>">
                    <span>🇮🇩</span> ID
                </a>
                <a href="?lang=en" class="lang-pill <?php echo current_lang() === 'en' ? 'lang-pill-active' : 'lang-pill-inactive'; ?>">
                    <span>🇬🇧</span> EN
                </a>
            </div>

            <!-- Theme Toggle (Light / Dark) -->
            <button id="theme-toggle" type="button"
                title="Toggle theme"
                class="w-10 h-10 flex items-center justify-center rounded-xl border border-slate-200 dark:border-white/10 bg-white/60 dark:bg-white/5 text-slate-600 dark:text-slate-300 hover:border-blue-400 hover:text-blue-600 dark:hover:border-blue-400 dark:hover:text-blue-400 transition-all">
                <!-- Moon: shown in light mode (click to go dark) -->
                <svg id="theme-icon-moon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <!-- Sun: shown in dark mode (click to go light) -->
                <svg id="theme-icon-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                </svg>
            </button>

            <a href="login.php" class="border border-slate-900 dark:border-white px-6 py-3 font-bold text-[10px] tracking-[0.2em] uppercase hover:bg-slate-900 hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors duration-300">
                <?php echo __t('nav_access_panel'); ?>
            </a>
        </div>
    </nav>

<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/spk/sw.js').catch(() => {});
    });
}
</script>