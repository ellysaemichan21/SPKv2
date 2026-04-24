<?php
// footer2.php — Authenticated inner-app footer
?>
    <footer class="bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200 dark:border-white/10 py-16 transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex flex-col items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="font-mono text-[9px] text-slate-500 dark:text-slate-400 uppercase tracking-[0.4em]"><?php echo __t('footer2_secure'); ?></span>
                </div>
                
                <p class="text-slate-400 dark:text-slate-500 text-[10px] font-medium uppercase tracking-[0.2em] max-w-lg leading-relaxed">
                    <?php echo __t('footer2_monitor'); ?>
                </p>

                <div class="w-12 h-px bg-slate-200 dark:bg-white/10"></div>

                <p class="text-slate-300 dark:text-slate-600 text-[9px] font-mono uppercase tracking-widest">
                    <?php echo __t('footer2_copyright'); ?>
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add("reveal-active"); });
            }, { threshold: 0.1 });
            document.querySelectorAll(".reveal-pop, .reveal-below").forEach((el) => observer.observe(el));
        });
    </script>
</body>
</html>