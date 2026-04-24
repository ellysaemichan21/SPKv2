<?php
// panduan.php
require_once 'header.php'; 
?>

<style>
    section { scroll-margin-top: 80px; }

    .glass-step {
        background: rgba(2, 6, 23, 0.03);
        border-left: 2px solid rgba(15, 23, 42, 0.12);
        padding: 2rem;
        transition: all 0.4s ease;
        border-radius: 0 1rem 1rem 0;
    }
    .glass-step:hover { background: rgba(2, 6, 23, 0.06); border-left-color: #38bdf8; }

    .dark .glass-step {
        background: rgba(255, 255, 255, 0.03);
        border-left: 2px solid rgba(255, 255, 255, 0.15);
    }
    .dark .glass-step:hover { background: rgba(255, 255, 255, 0.07); border-left-color: #38bdf8; }
</style>

<main class="bg-slate-50 dark:bg-slate-950 transition-colors duration-500">

    <section id="penggunaan" class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden border-b border-slate-200 dark:border-white/5">
        <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-30 dark:opacity-40">
            <source src="cybss.mp4" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-white/70 dark:bg-black/60 z-10 transition-colors duration-500"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-8 w-full py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="reveal-left">
                    <h1 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-none mb-8 transition-colors duration-500">
                        <?php echo __t('panduan_badge'); ?> <br><span class="font-light text-slate-500 dark:text-slate-400 italic"><?php echo __t('panduan_badge_sub'); ?></span>
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 text-lg font-light max-w-md leading-relaxed">
                        <?php echo __t('panduan_desc'); ?>
                    </p>
                </div>

                <div class="space-y-6 reveal-right">
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2"><?php echo __t('panduan_step1_num'); ?></span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2 transition-colors duration-500"><?php echo __t('panduan_step1_title'); ?></h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm"><?php echo __t('panduan_step1_desc'); ?></p>
                    </div>
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2"><?php echo __t('panduan_step2_num'); ?></span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2 transition-colors duration-500"><?php echo __t('panduan_step2_title'); ?></h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm"><?php echo __t('panduan_step2_desc'); ?></p>
                    </div>
                    <div class="glass-step">
                        <span class="font-mono text-brand-400 text-xs tracking-widest uppercase block mb-2"><?php echo __t('panduan_step3_num'); ?></span>
                        <h3 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-2 transition-colors duration-500"><?php echo __t('panduan_step3_title'); ?></h3>
                        <p class="text-slate-600 dark:text-slate-500 text-sm"><?php echo __t('panduan_step3_desc'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="arsitektur" class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-white dark:bg-[#050505] z-0 transition-colors duration-500"></div>
        <div class="absolute inset-0 opacity-[0.08] dark:opacity-10 z-10" style="background-image: radial-gradient(circle, #38bdf8 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="relative z-20 max-w-7xl mx-auto px-8 w-full text-center">
            <div class="mb-20 reveal-up">
                <h2 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-none mb-6 transition-colors duration-500">
                    <?php echo __t('panduan_arch_title'); ?> <br><span class="font-light text-brand-500 dark:text-brand-400"><?php echo __t('panduan_arch_sub'); ?></span>
                </h2>
                <p class="text-slate-600 dark:text-slate-500 text-lg font-mono tracking-widest uppercase"><?php echo __t('panduan_arch_std'); ?></p>
            </div>

            <div class="grid md:grid-cols-3 gap-12 reveal-below">
                <div class="text-center group">
                    <div class="w-14 h-14 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400 group-hover:bg-brand-500/10 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest transition-colors duration-500"><?php echo __t('panduan_e2e_title'); ?></h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light"><?php echo __t('panduan_e2e_desc'); ?></p>
                </div>

                <div class="text-center group">
                    <div class="w-14 h-14 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400 group-hover:bg-brand-500/10 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest transition-colors duration-500"><?php echo __t('panduan_zk_title'); ?></h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light"><?php echo __t('panduan_zk_desc'); ?></p>
                </div>

                <div class="text-center group">
                    <div class="w-14 h-14 bg-slate-900/5 dark:bg-white/5 border border-slate-900/10 dark:border-white/10 rounded-xl flex items-center justify-center mx-auto mb-6 text-brand-500 dark:text-brand-400 group-hover:bg-brand-500/10 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 dark:text-white font-oswald text-xl uppercase mb-4 tracking-widest transition-colors duration-500"><?php echo __t('panduan_audit_title'); ?></h4>
                    <p class="text-slate-600 dark:text-slate-500 text-sm leading-relaxed font-light"><?php echo __t('panduan_audit_desc'); ?></p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require_once 'footer.php'; ?>