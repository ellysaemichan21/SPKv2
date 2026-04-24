<?php
// footer.php
?>
    <footer class="bg-[#020202] border-t border-white/10 pt-24 pb-12 relative z-50">
        <div class="max-w-7xl mx-auto px-6 md:px-12">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 lg:gap-8 mb-20">
                
                <div class="lg:col-span-2">
                    <a href="index.php" class="flex items-center gap-3 mb-6 group inline-flex">
                        <svg class="w-6 h-6 text-white transform group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <span class="font-black text-2xl tracking-tighter uppercase text-white">VOTE.HUB</span>
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed mb-8 max-w-sm">
                        <?php echo __t('footer_tagline'); ?>
                    </p>
                    <div class="inline-flex items-center gap-3 bg-white/5 border border-white/10 px-4 py-2 text-[10px] uppercase tracking-[0.2em] font-bold text-slate-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        <?php echo __t('footer_systems_ok'); ?>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-bold text-[10px] tracking-[0.2em] uppercase mb-6"><?php echo __t('footer_infra'); ?></h4>
                    <ul class="space-y-4 text-sm text-slate-500 font-medium">
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_net_status'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_encryption'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_node_arch'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_audit_log'); ?></a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-[10px] tracking-[0.2em] uppercase mb-6"><?php echo __t('footer_resources'); ?></h4>
                    <ul class="space-y-4 text-sm text-slate-500 font-medium">
                        <li><a href="panduan.php" class="hover:text-white transition-colors"><?php echo __t('footer_user_guide'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_api_doc'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_help'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_bug'); ?></a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-[10px] tracking-[0.2em] uppercase mb-6"><?php echo __t('footer_legal'); ?></h4>
                    <ul class="space-y-4 text-sm text-slate-500 font-medium">
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_privacy'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_tos'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_integrity'); ?></a></li>
                        <li><a href="#" class="hover:text-white transition-colors"><?php echo __t('footer_compliance'); ?></a></li>
                    </ul>
                </div>

            </div>

            <div class="border-y border-white/10 py-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-widest mb-2"><?php echo __t('footer_updates'); ?></h4>
                    <p class="text-slate-500 text-xs"><?php echo __t('footer_sub_desc'); ?></p>
                </div>
                <form class="flex w-full md:w-auto gap-2">
                    <input type="email" placeholder="<?php echo __t('footer_email_ph'); ?>" class="bg-white/5 border border-white/10 text-white px-6 py-3 text-sm focus:outline-none focus:border-brand-500 min-w-[250px] font-mono placeholder:text-slate-600">
                    <button type="submit" class="bg-white text-black px-6 py-3 font-bold text-[10px] tracking-[0.2em] uppercase hover:bg-slate-200 transition-colors">
                        <?php echo __t('footer_subscribe'); ?>
                    </button>
                </form>
            </div>

            <div class="pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-slate-600 text-[10px] font-mono uppercase tracking-[0.1em]">
                    <?php echo sprintf(__t('footer_copyright'), date('Y')); ?>
                </div>
                
                <div class="flex items-center gap-6 text-slate-500">
                    <a href="#" class="hover:text-white transition-colors">
                        <span class="sr-only">Twitter / X</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 24.95H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.008 5.936H5.045z"/></svg>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <span class="sr-only">GitHub</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                    </a>
                    <a href="#" class="hover:text-white transition-colors">
                        <span class="sr-only">LinkedIn</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
            
        </div>
    </footer>
</body>
</html>