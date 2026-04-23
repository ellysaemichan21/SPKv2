<?php
// footer2.php
?>
    <footer class="bg-slate-50 border-t border-slate-100 py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex flex-col items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em]">Secure Encryption Active</span>
                </div>
                
                <p class="text-slate-400 text-[10px] font-medium uppercase tracking-[0.2em] max-w-lg leading-relaxed">
                    Sistem ini dipantau secara ketat untuk menjamin integritas demokrasi. <br> Segala bentuk manipulasi akan ditindak sesuai hukum yang berlaku.
                </p>

                <div class="w-12 h-px bg-slate-200"></div>

                <p class="text-slate-300 text-[9px] font-mono uppercase tracking-widest">
                    &copy; 2026 VOTE.HUB CORE • UNIVERSITY EDITION
                </p>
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