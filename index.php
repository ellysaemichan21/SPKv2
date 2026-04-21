<?php
// index.php
require_once 'header.php'; 
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@300;500;700&family=Space+Mono&display=swap');
    
    .font-oswald { font-family: 'Oswald', sans-serif; }
    .font-mono { font-family: 'Space Mono', monospace; }
</style>

<main class="relative min-h-screen overflow-hidden">
    <div class="fixed inset-0 -z-20 pointer-events-none">
        <video autoplay muted loop playsinline class="w-full h-full object-cover">
            <source src="cybss.mp4" type="video/mp4">
        </video>
    </div>
    <div class="fixed inset-0 -z-10 bg-slate-950/65 pointer-events-none"></div>
    <div class="fixed inset-0 -z-10 bg-dot-pattern opacity-40 pointer-events-none"></div>

    <div class="relative z-10">
    <section class="relative pt-40 pb-24 px-8 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[560px] bg-blue-50/60 rounded-full blur-[120px] -z-10"></div>

        <div class="max-w-7xl mx-auto reveal-pop">
            <div class="inline-flex items-center gap-4 px-6 py-2 rounded-full bg-white border border-blue-100 text-blue-600 mb-10 shadow-sm">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                <span class="text-[11px] font-black uppercase tracking-[0.4em]">Sistem Voting Terverifikasi</span>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-end">
                <div>
                    <h1 class="text-slate-900 font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-[0.9] mb-8">
                        Pilihan Anda, <br><span class="text-blue-600 font-light italic">Masa Depan Bersama.</span>
                    </h1>
                    <p class="text-slate-600 text-lg md:text-xl font-light max-w-2xl leading-relaxed">
                        Platform pemungutan suara digital dengan identitas terverifikasi, audit jelas, dan pengalaman voting yang cepat di semua perangkat.
                    </p>
                </div>

                <div class="bg-white border-2 border-slate-200/70 rounded-[2.5rem] p-8 md:p-10 shadow-xl">
                    <p class="font-mono text-[10px] text-blue-500 uppercase tracking-[0.4em] mb-4">Access Node</p>
                    <h2 class="text-slate-900 font-oswald text-4xl uppercase tracking-tight leading-tight mb-3">
                        Masuk ke Ruang Voting
                    </h2>
                    <p class="text-slate-500 text-sm leading-relaxed mb-8">
                        Login untuk memulai sesi pemilihan dan berpartisipasi dalam event yang sedang aktif.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="login.php" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 hover:bg-blue-600 text-white font-bold text-[11px] uppercase tracking-[0.3em] rounded-2xl transition-all shadow-lg hover:shadow-blue-200">
                            Mulai Voting
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                        <a href="ballot.php" class="inline-flex items-center justify-center px-8 py-4 bg-blue-50 border border-blue-200 hover:bg-blue-100 text-blue-700 font-bold text-[11px] uppercase tracking-[0.3em] rounded-2xl transition-all">
                            Lihat Event
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pb-20">
        <div class="flex items-center gap-8 mb-12 reveal-pop">
            <h2 class="text-slate-900 font-oswald text-5xl uppercase tracking-tighter whitespace-nowrap">
                Kenapa Platform Ini
            </h2>
            <div class="flex-grow h-px bg-slate-200"></div>
            <span class="font-mono text-[10px] text-slate-400 uppercase tracking-[0.4em]">
                Auth_Level: Secure
            </span>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="group relative bg-white border-2 border-slate-200/70 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 hover:shadow-xl hover:shadow-blue-100 reveal-below">
                <div class="w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 font-oswald text-3xl uppercase tracking-tight mb-3">Keamanan Terlapis</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Sistem validasi akses dan enkripsi data menjaga kerahasiaan suara setiap pemilih.
                </p>
            </div>

            <div class="group relative bg-white border-2 border-slate-200/70 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 hover:shadow-xl hover:shadow-blue-100 reveal-below">
                <div class="w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 font-oswald text-3xl uppercase tracking-tight mb-3">Akses Fleksibel</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
                    Mendukung sesi publik maupun privat untuk berbagai jenis pemilihan dan organisasi.
                </p>
            </div>

            <div class="group relative bg-white border-2 border-slate-200/70 rounded-[2.5rem] p-8 transition-all duration-500 hover:border-blue-600 hover:shadow-xl hover:shadow-blue-100 reveal-below">
                <div class="w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-slate-900 font-oswald text-3xl uppercase tracking-tight mb-3">Transparansi Hasil</h3>
                <p class="text-slate-500 text-sm leading-relaxed">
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
                <h3 class="font-oswald text-3xl uppercase tracking-widest text-slate-900">
                    Siap Menentukan <span class="text-blue-600 italic">Pilihan Anda?</span>
                </h3>
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest mt-2 max-w-lg">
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