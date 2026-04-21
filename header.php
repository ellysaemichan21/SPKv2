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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background-color: #000; }
        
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
            background-color: white; transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
    </style>
</head>
<body class="text-white antialiased selection:bg-white selection:text-black">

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
                    navbar.classList.add('py-4', 'bg-black/90', 'backdrop-blur-md', 'border-b', 'border-white/10');
                } else {
                    navbar.classList.add('py-8', 'bg-transparent');
                    navbar.classList.remove('py-4', 'bg-black/90', 'backdrop-blur-md', 'border-b', 'border-white/10');
                }
            });
        });
    </script>

    <nav id="smart-navbar" class="fixed top-0 w-full z-50 transition-all duration-500 ease-in-out py-8 bg-transparent px-6 md:px-12 flex justify-between items-center">
        
        <a href="index.php" class="flex items-center gap-3 group">
            <svg class="w-6 h-6 text-white transform group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <span class="font-black text-xl tracking-tighter uppercase text-white">VOTE.HUB</span>
        </a>

        <div class="hidden md:flex items-center gap-10 font-bold text-[10px] text-slate-300 uppercase tracking-[0.2em]">
            <a href="index.php" class="nav-link hover:text-white transition-colors">Beranda</a>
            <a href="panduan.php" class="nav-link hover:text-white transition-colors">Cara Kerja</a>
            <div class="flex items-center gap-2 text-brand-400 ml-4 border-l border-white/20 pl-6">
                <span class="w-1.5 h-1.5 bg-brand-400 rounded-full animate-pulse"></span>
                NODE AKTIF
            </div>
        </div>

        <div>
            <a href="login.php" class="border border-white text-white px-6 py-3 font-bold text-[10px] tracking-[0.2em] uppercase hover:bg-white hover:text-black transition-colors duration-300">
                Akses Panel
            </a>
        </div>
    </nav>