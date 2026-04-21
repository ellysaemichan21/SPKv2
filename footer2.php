<?php
// footer2.php
?>
    <footer class="relative bg-slate-50 border-t border-slate-200/70 pt-16 pb-12 mt-8 overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-blue-100/30 to-transparent pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 relative">
            <div class="bg-white border border-slate-200 rounded-[2rem] p-7 md:p-9 shadow-sm mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                    <div>
                        <div class="inline-flex items-center gap-2 mb-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="font-mono text-[9px] text-slate-500 uppercase tracking-[0.35em]">Secure Encryption Active</span>
                        </div>
                        <p class="text-slate-500 text-[11px] md:text-xs uppercase tracking-[0.18em] leading-relaxed max-w-2xl">
                            Sistem ini dipantau secara ketat untuk menjaga integritas pemilihan. Seluruh aktivitas tercatat dan diaudit untuk memastikan proses berjalan adil, aman, dan transparan.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="results.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-slate-900 text-white hover:bg-blue-600 transition-colors font-bold text-[10px] uppercase tracking-[0.25em]">
                            Lihat Hasil
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-slate-400 text-[10px] font-mono uppercase tracking-widest text-center md:text-left">
                    &copy; 2026 VOTE.HUB CORE • UNIVERSITY EDITION
                </p>
                <div class="flex items-center gap-3 text-[10px] font-mono uppercase tracking-[0.2em] text-slate-400">
                    <span>Network: Stable</span>
                    <span class="text-slate-300">|</span>
                    <span>Protocol: v2</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Refresh intersection observer for the light theme
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) entry.target.classList.add("reveal-active");
            });
        }, { threshold: 0.1 });
        document.querySelectorAll(".reveal-pop").forEach((el) => observer.observe(el));
    </script>
</body>
</html>