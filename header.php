<?php
// header.php
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Demokrasi Digital</title>
    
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
        // Theme initialization (System/Light/Dark) to prevent FOUC
        // Stored in localStorage `vh_theme_preference` as: 'system' | 'light' | 'dark'
        (function () {
            const KEY = 'vh_theme_preference';

            function getSystemTheme() {
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            function getSavedPreference() {
                try {
                    const pref = localStorage.getItem(KEY);
                    if (pref === 'system' || pref === 'light' || pref === 'dark') return pref;
                    // Back-compat with older key `theme` (light/dark only)
                    const legacy = localStorage.getItem('theme');
                    if (legacy === 'light' || legacy === 'dark') return legacy;
                } catch (_) {}
                return 'system';
            }

            const pref = getSavedPreference();
            const actual = pref === 'system' ? getSystemTheme() : pref;
            document.documentElement.classList.toggle('dark', actual === 'dark');
        })();
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        
        /* Reveal Animations */
        .reveal-up { opacity: 0; transform: translateY(40px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-left { opacity: 0; transform: translateX(-40px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-right { opacity: 0; transform: translateX(40px); transition: all 1s cubic-bezier(0.16, 1, 0.3, 1); }
        .reveal-active { opacity: 1; transform: translate(0, 0); }
        .delay-100 { transition-delay: 100ms; }
        .delay-200 { transition-delay: 200ms; }

        /* Custom Hover Underline for Nav Links */
        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 1px; bottom: -4px; left: 0;
            background-color: currentColor; transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-white antialiased selection:bg-brand-500 selection:text-white transition-colors duration-500">

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add("reveal-active"); });
            }, { threshold: 0.1, rootMargin: "0px 0px -50px 0px" });
            document.querySelectorAll(".reveal-up, .reveal-left, .reveal-right").forEach((el) => observer.observe(el));

            // Smart Navbar Scroll Effect
            const navbar = document.getElementById('smart-navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.remove('py-8', 'bg-transparent');
                    navbar.classList.add('py-4', 'bg-white/90', 'dark:bg-black/90', 'backdrop-blur-md', 'border-b', 'border-slate-200', 'dark:border-white/10', 'shadow-sm', 'dark:shadow-none');
                } else {
                    navbar.classList.add('py-8', 'bg-transparent');
                    navbar.classList.remove('py-4', 'bg-white/90', 'dark:bg-black/90', 'backdrop-blur-md', 'border-b', 'border-slate-200', 'dark:border-white/10', 'shadow-sm', 'dark:shadow-none');
                }
            });
            
            // Theme toggler
            const themeToggleBtn = document.getElementById('theme-toggle');
            const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
            const themeToggleSystemIcon = document.getElementById('theme-toggle-system-icon');
            const themeToggleLabel = document.getElementById('theme-toggle-label');

            const THEME_KEY = 'vh_theme_preference'; // 'system' | 'light' | 'dark'

            function getSystemTheme() {
                return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            function getSavedThemePreference() {
                try {
                    const pref = localStorage.getItem(THEME_KEY);
                    if (pref === 'system' || pref === 'light' || pref === 'dark') return pref;
                    const legacy = localStorage.getItem('theme');
                    if (legacy === 'light' || legacy === 'dark') return legacy;
                } catch (e) {}
                return 'system';
            }

            function saveThemePreference(pref) {
                try {
                    localStorage.setItem(THEME_KEY, pref);
                } catch (e) {}
            }

            function applyTheme(pref) {
                const actual = pref === 'system' ? getSystemTheme() : pref;
                document.documentElement.classList.toggle('dark', actual === 'dark');
                if (themeToggleLabel) themeToggleLabel.textContent = pref.charAt(0).toUpperCase() + pref.slice(1);
            }

            function cycleThemePreference(pref) {
                if (pref === 'system') return 'light';
                if (pref === 'light') return 'dark';
                return 'system';
            }

            function updateThemeIcons() {
                const pref = getSavedThemePreference();
                const actualIsDark = document.documentElement.classList.contains('dark');

                // System icon shows only when user preference is system
                if (themeToggleSystemIcon) themeToggleSystemIcon.classList.toggle('hidden', pref !== 'system');

                // When in system mode, show sun/moon based on actual theme
                const showLight = pref !== 'system' ? pref === 'dark' : actualIsDark;
                const showDark = pref !== 'system' ? pref === 'light' : !actualIsDark;

                themeToggleLightIcon.classList.toggle('hidden', !showLight);
                themeToggleDarkIcon.classList.toggle('hidden', !showDark);
            }

            let pref = getSavedThemePreference();
            applyTheme(pref);
            updateThemeIcons();

            themeToggleBtn.addEventListener('click', function() {
                pref = cycleThemePreference(pref);
                saveThemePreference(pref);
                applyTheme(pref);
                updateThemeIcons();
            });

            // If device theme changes while preference is system, re-apply
            window.matchMedia?.('(prefers-color-scheme: dark)')?.addEventListener('change', () => {
                if (getSavedThemePreference() === 'system') {
                    applyTheme('system');
                    updateThemeIcons();
                }
            });
        });
    </script>

    <nav id="smart-navbar" class="fixed top-0 w-full z-50 transition-all duration-500 ease-in-out py-8 bg-transparent px-6 md:px-12 flex justify-between items-center">
        
        <a href="index.php" class="flex items-center gap-3 group">
            <svg class="w-6 h-6 transform group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <span class="font-black text-xl tracking-tighter uppercase">VOTE.HUB</span>
        </a>

        <div class="hidden md:flex items-center gap-10 font-bold text-[10px] text-slate-500 dark:text-slate-300 uppercase tracking-[0.2em]">
            <a href="index.php" class="nav-link hover:text-slate-900 dark:hover:text-white transition-colors">Beranda</a>
            <a href="panduan.php" class="nav-link hover:text-slate-900 dark:hover:text-white transition-colors">Cara Kerja</a>
            <div class="flex items-center gap-2 text-brand-500 dark:text-brand-400 ml-4 border-l border-slate-300 dark:border-white/20 pl-6">
                <span class="w-1.5 h-1.5 bg-brand-500 dark:bg-brand-400 rounded-full animate-pulse"></span>
                NODE AKTIF
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button id="theme-toggle" type="button" class="text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none rounded-lg text-sm px-3 py-2.5 transition-colors flex items-center gap-2">
                <span id="theme-toggle-label" class="text-[10px] font-bold tracking-[0.2em] uppercase text-slate-500 dark:text-slate-300">System</span>
                <svg id="theme-toggle-system-icon" class="hidden w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 4a2 2 0 012-2h10a2 2 0 012 2v7a2 2 0 01-2 2H9.414l-2.707 2.707A1 1 0 015 15.293V13a2 2 0 01-2-2V4zm2 0h10v7H8.586L7 12.586V11H5V4z" clip-rule="evenodd"></path></svg>
                <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
            </button>
            <a href="login.php" class="border border-slate-900 dark:border-white px-6 py-3 font-bold text-[10px] tracking-[0.2em] uppercase hover:bg-slate-900 hover:text-white dark:hover:bg-white dark:hover:text-black transition-colors duration-300">
                Akses Panel
            </a>
        </div>
    </nav>