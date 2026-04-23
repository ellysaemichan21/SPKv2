<?php
// panduan.php
require_once 'header.php'; 
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@300;500;700&family=Space+Mono&display=swap');
    
    .font-oswald { font-family: 'Oswald', sans-serif; }
    .font-mono { font-family: 'Space Mono', monospace; }

    /* This prevents the Navbar from covering the section title after jumping */
    section { scroll-margin-top: 80px; }

    .glass-step {
        background: rgba(2, 6, 23, 0.03);
        border-left: 1px solid rgba(15, 23, 42, 0.15);
        padding: 2rem;
        transition: all 0.4s ease;
    }
    .glass-step:hover { background: rgba(2, 6, 23, 0.06); border-left-color: #38bdf8; }

    .dark .glass-step {
        background: rgba(255, 255, 255, 0.03);
        border-left: 1px solid rgba(255, 255, 255, 0.2);
    }
    .dark .glass-step:hover { background: rgba(255, 255, 255, 0.07); border-left-color: #38bdf8; }
</style>

<main class="bg-slate-50 dark:bg-black">

    <section id="penggunaan" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden border-b border-white/5">
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-40">
            <source src="cybss.mp4" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-white/65 dark:bg-black/60 z-10"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-8 w-full py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="reveal-left">
                    <h1 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-none mb-8">
                        Protokol <br><span class="font-light text-slate-500 dark:text-slate-400 italic">Memilih.</span>
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 text-lg font-light max-w-md leading-relaxed">
                        Ikuti standarisasi operasional untuk memastikan hak suara Anda tercatat dengan valid dalam sistem VOTE.HUB.
                    </p>
                </div>

                <div class="space-y-6 reveal-right">
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2">Langkah 01</span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2">Otentikasi Identitas</h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm">Masukkan NPM/Identitas resmi Anda pada gerbang masuk untuk memverifikasi hak suara.</p>
                    </div>
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2">Langkah 02</span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2">Seleksi Kandidat</h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm">Pelajari visi dan misi setiap kandidat dalam bilik suara digital yang aman.</p>
                    </div>
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2">Langkah 03</span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2">Konfirmasi Final</h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm">Klik 'Kirim Suara' dan sistem akan melakukan enkripsi instan pada pilihan Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="arsitektur" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-white dark:bg-[#050505] z-0"></div>
        <div class="absolute inset-0 opacity-[0.08] dark:opacity-10 z-10" style="background-image: radial-gradient(circle, #38bdf8 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-8 w-full text-center">
            <div class="mb-20 reveal-up">
                <h2 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-none mb-6">
                    Arsitektur <br><span class="font-light text-brand-500 dark:text-brand-400">Keamanan.</span>
                </h2>
                <p class="text-slate-600 dark:text-slate-500 text-lg font-mono tracking-widest uppercase">Encryption Standard: AES-256 GCM</p>
            </div>

            <div class="grid md:grid-cols-3 gap-12 reveal-below">
                <div class="text-center">
                    <div class="w-12 h-12 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest">End-to-End</h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light">Data dienkripsi pada perangkat pemilih sebelum dikirim ke database pusat.</p>
                </div>

                <div class="text-center">
                    <div class="w-12 h-12 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest">Zero Knowledge</h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light">Sistem memisahkan metadata pemilih dari konten suara untuk anonimitas mutlak.</p>
                </div>

                <div class="text-center">
                    <div class="w-12 h-12 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest">Audit Immutability</h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light">Setiap suara yang masuk dikunci dan tidak dapat diubah oleh administrator sekalipun.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require_once 'footer.php'; ?>