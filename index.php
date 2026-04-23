<?php
// index.php
require_once 'header.php'; 
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@300;500;700&family=Space+Mono&display=swap');
    
    .font-oswald { font-family: 'Oswald', sans-serif; }
    .font-mono { font-family: 'Space Mono', monospace; }

    .bg-dot-pattern {
        background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
        background-size: 32px 32px;
    }
</style>

<main class="relative min-h-screen overflow-hidden">
    <div class="fixed inset-0 -z-20 pointer-events-none">
        <video autoplay muted loop playsinline class="w-full h-full object-cover">
            <source src="cybss.mp4" type="video/mp4">
        </video>
    </div>
    <div class="fixed inset-0 -z-10 bg-white/60 dark:bg-slate-950/65 pointer-events-none transition-colors duration-500"></div>
    <div class="fixed inset-0 -z-10 bg-dot-pattern opacity-20 dark:opacity-40 pointer-events-none transition-opacity duration-500"></div>

    <div class="relative z-10">
    <section class="relative pt-40 pb-24 px-8 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[560px] bg-blue-50/60 rounded-full blur-[120px] -z-10"></div>

        <div class="max-w-7xl mx-auto reveal-pop">
            <div class="inline-flex items-center gap-4 px-6 py-2 rounded-full bg-white dark:bg-slate-900/60 dark:backdrop-blur-md border border-blue-100 dark:border-white/10 text-blue-600 dark:text-blue-400 mb-10 shadow-sm transition-colors duration-500">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                <span class="text-[11px] font-black uppercase tracking-[0.4em]">Sistem Voting Terverifikasi</span>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-end">
                <div>
                    <h1 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-[0.9] mb-8 transition-colors duration-500">
                        Pilihan Anda, <br><span class="text-blue-600 dark:text-blue-400 font-light italic">Masa Depan Bersama.</span>
                    </h1>
                    <p class="text-slate-600 dark:text-slate-300 text-lg md:text-xl font-light max-w-2xl leading-relaxed transition-colors duration-500">
                        Platform pemungutan suara digital dengan identitas terverifikasi, audit jelas, dan pengalaman voting yang cepat di semua perangkat.
                    </p>
                </div>

                <div class="bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border-2 border-slate-200/70 dark:border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-xl transition-colors duration-500">
                    <p class="font-mono text-[10px] text-blue-500 dark:text-blue-400 uppercase tracking-[0.4em] mb-4">Access Node</p>
                    <h2 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tight leading-tight mb-3 transition-colors duration-500">
                        Masuk ke Ruang Voting
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-8 transition-colors duration-500">
                        Login untuk memulai sesi pemilihan dan berpartisipasi dalam event yang sedang aktif.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="login.php" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 hover:bg-blue-600 text-white font-bold text-[11px] uppercase tracking-[0.3em] rounded-2xl transition-all shadow-lg hover:shadow-blue-200">
                            Mulai Voting
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                        <a href="ballot.php" class="inline-flex items-center justify-center px-8 py-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-500/30 hover:bg-blue-100 dark:hover:bg-blue-800/40 text-blue-700 dark:text-blue-400 font-bold text-[11px] uppercase tracking-[0.3em] rounded-2xl transition-all">
                            Lihat Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pb-20">
        <div class="flex items-center gap-8 mb-12 reveal-pop">
            <h2 class="text-slate-900 dark:text-white font-oswald text-5xl uppercase tracking-tighter whitespace-nowrap transition-colors duration-500">
                Kenapa Platform Ini
            </h2>
            <div class="flex-grow h-px bg-slate-200 dark:bg-white/10 transition-colors duration-500"></div>
            <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-[0.4em] transition-colors duration-500">
                Auth_Level: Secure
            </span>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="group relative bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border-2 border-slate-200/70 dark:border-white/10 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 dark:hover:border-blue-500 hover:shadow-xl hover:shadow-blue-100 dark:hover:shadow-blue-900/20 reveal-below">
                <div class="w-14 h-14 bg-slate-900 dark:bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6 transition-colors duration-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 dark:text-white font-oswald text-3xl uppercase tracking-tight mb-3 transition-colors duration-500">Keamanan Terlapis</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed transition-colors duration-500">
                    Sistem validasi akses dan enkripsi data menjaga kerahasiaan suara setiap pemilih.
                </p>
            </div>

            <div class="group relative bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border-2 border-slate-200/70 dark:border-white/10 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 dark:hover:border-blue-500 hover:shadow-xl hover:shadow-blue-100 dark:hover:shadow-blue-900/20 reveal-below">
                <div class="w-14 h-14 bg-slate-900 dark:bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6 transition-colors duration-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 dark:text-white font-oswald text-3xl uppercase tracking-tight mb-3 transition-colors duration-500">Akses Fleksibel</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed transition-colors duration-500">
                    Mendukung sesi publik maupun privat untuk berbagai jenis pemilihan dan organisasi.
                </p>
            </div>

            <div class="group relative bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border-2 border-slate-200/70 dark:border-white/10 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 dark:hover:border-blue-500 hover:shadow-xl hover:shadow-blue-100 dark:hover:shadow-blue-900/20 reveal-below">
                <div class="w-14 h-14 bg-slate-900 dark:bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6 transition-colors duration-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 dark:text-white font-oswald text-3xl uppercase tracking-tight mb-3 transition-colors duration-500">Transparansi Hasil</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed transition-colors duration-500">
                    Rekap suara disajikan rapi dan mudah dipantau tanpa mengorbankan privasi pemilih.
                </p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pb-32">
        <div class="mb-16 bg-blue-900/10 border border-blue-500/30 rounded-[2.5rem] p-8 md:p-10 flex flex-col md:flex-row items-center justify-between backdrop-blur-md relative overflow-hidden group">
            <div class="absolute inset-0 bg-blue-500/5 translate-y-full group-hover:translate-y-0 transition-transform duration-700 ease-in-out z-0"></div>

            <div class="relative z-10 text-center md:text-left mb-6 md:mb-0">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(37,99,235,0.8)]"></div>
                    <span class="font-mono text-[9px] text-blue-400 uppercase tracking-[0.4em]">Ready Signal</span>
                </div>
                <h3 class="font-oswald text-3xl uppercase tracking-widest text-slate-900 dark:text-white transition-colors duration-500">
                    Siap Menentukan <span class="text-blue-600 italic">Pilihan Anda?</span>
                </h3>
                <p class="font-mono text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-2 max-w-lg transition-colors duration-500">
                    Akses sesi yang aktif sekarang dan berikan suara Anda dengan aman.
                </p>
            </div>

            <div class="relative z-10 shrink-0">
                <a href="login.php" class="inline-flex items-center gap-3 px-8 py-5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-[10px] uppercase tracking-[0.4em] rounded-full transition-all shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:shadow-[0_0_40px_rgba(37,99,235,0.6)] hover:-translate-y-1">
                    Login Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    </div>
</main>

<?php require_once 'footer.php'; ?>