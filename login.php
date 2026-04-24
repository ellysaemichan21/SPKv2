<?php
// login.php
require_once 'header.php';
?>

<style>
    .form-container { transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1); }
    .hidden-form { display: none; opacity: 0; transform: translateY(20px); }
    .active-form { display: block; opacity: 1; transform: translateY(0); }
    .tab-active   { border-bottom: 2px solid #38bdf8; }
    .tab-inactive { color: #94a3b8; border-bottom: 2px solid transparent; }
</style>

<main class="relative min-h-screen flex items-center justify-center py-24 overflow-hidden">
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-40">
        <source src="cybss.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-white/80 dark:bg-black/80 z-10 transition-colors duration-500"></div>

    <div class="relative z-20 w-full max-w-[450px] px-6">
        <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-white/10 backdrop-blur-3xl shadow-2xl bg-white/70 dark:bg-black/50 transition-colors duration-500">
            
            <div class="flex gap-8 mb-12 border-b border-slate-200 dark:border-white/5 transition-colors duration-500">
                <button id="tab-login"    onclick="switchForm('login')"    class="tab-active pb-4 font-oswald uppercase tracking-[0.2em] text-base text-slate-900 dark:text-white transition-all"><?php echo __t('login_tab_login'); ?></button>
                <button id="tab-register" onclick="switchForm('register')" class="tab-inactive pb-4 font-oswald uppercase tracking-[0.2em] text-base text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white transition-all"><?php echo __t('login_tab_register'); ?></button>
            </div>

            <!-- Login Form -->
            <div id="form-login" class="form-container active-form">
                <div class="mb-10">
                    <h2 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tighter transition-colors duration-500"><?php echo __t('login_title'); ?></h2>
                    <p class="font-mono text-sm text-slate-500 uppercase tracking-[0.3em] mt-2"><?php echo __t('login_subtitle'); ?></p>
                </div>

                <form action="proses_login.php" method="POST" class="space-y-8" autocomplete="off">
                    <input type="text"     name="fake_username" style="display:none" aria-hidden="true">
                    <input type="password" name="fake_password" style="display:none" aria-hidden="true">

                    <div class="group">
                        <label class="block font-mono text-xs md:text-sm text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('login_npm_label'); ?></label>
                        <input type="text" name="npm" maxlength="10" required autocomplete="off"
                               class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-2xl py-2 outline-none focus:border-blue-500 transition-colors duration-500">
                    </div>
                    <div class="group">
                        <label class="block font-mono text-xs md:text-sm text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('login_pin_label'); ?></label>
                        <input type="password" name="pin" maxlength="6" required autocomplete="new-password"
                               class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-2xl py-2 outline-none focus:border-blue-500 transition-colors duration-500 tracking-[0.5em]">
                    </div>
                    <button type="submit" class="w-full bg-slate-900 dark:bg-white text-white dark:text-black py-5 rounded-full font-bold text-sm md:text-base tracking-[0.4em] uppercase hover:bg-blue-600 dark:hover:bg-blue-500 hover:text-white transition-all">
                        <?php echo __t('login_btn'); ?>
                    </button>
                </form>
            </div>

            <!-- Register Form -->
            <div id="form-register" class="form-container hidden-form">
                <div class="mb-10">
                    <h2 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tighter transition-colors duration-500"><?php echo __t('register_title'); ?></h2>
                    <p class="font-mono text-sm text-slate-500 uppercase tracking-[0.3em] mt-2"><?php echo __t('register_subtitle'); ?></p>
                </div>

                <form onsubmit="return validateRegister(this)" action="proses_daftar.php" method="POST" class="space-y-8" autocomplete="off">
                    <input type="text"  name="fake_reg_username" style="display:none" aria-hidden="true">
                    <input type="email" name="fake_reg_email"    style="display:none" aria-hidden="true">

                    <div class="group">
                        <label class="block font-mono text-xs md:text-sm text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('register_npm_label'); ?></label>
                        <input type="text" name="npm" id="reg-npm" maxlength="10" required autocomplete="off"
                               class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-2xl py-2 outline-none focus:border-blue-500 transition-colors duration-500">
                        <p id="npm-error" class="text-xs text-red-500 mt-2 font-mono uppercase hidden"><?php echo __t('npm_error'); ?></p>
                    </div>
                    <div class="group">
                        <label class="block font-mono text-xs md:text-sm text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('register_email_label'); ?></label>
                        <input type="email" name="email" required autocomplete="off"
                               class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-2xl py-2 outline-none focus:border-blue-500 transition-colors duration-500">
                    </div>
                    <button type="submit" class="w-full bg-blue-500 text-white py-5 rounded-full font-bold text-sm md:text-base tracking-[0.4em] uppercase hover:shadow-[0_0_30px_rgba(14,165,233,0.4)] transition-all">
                        <?php echo __t('register_btn'); ?>
                    </button>
                </form>
            </div>

            <div class="mt-14 pt-8 border-t border-slate-200 dark:border-white/5 text-center transition-colors duration-500">
                <p class="text-xs text-slate-500 dark:text-slate-600 font-mono tracking-[0.5em] uppercase mb-5"><?php echo __t('login_internal'); ?></p>
                <a href="admin_login.php" class="inline-flex items-center gap-3 text-slate-500 hover:text-blue-600 dark:hover:text-blue-400 transition-all group">
                    <div class="w-8 h-8 rounded-lg border border-slate-300 dark:border-white/5 flex items-center justify-center group-hover:border-blue-500/40 transition-all">
                        <svg class="w-3 h-3 opacity-40 group-hover:opacity-100 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-bold uppercase tracking-[0.3em]"><?php echo __t('login_secure_terminal'); ?></span>
                </a>
            </div>

        </div> 
    </div>
</main>

<script>
    const NPM_ERROR_MSG = <?php echo json_encode(__t('npm_error')); ?>;

    function switchForm(mode) {
        const loginForm    = document.getElementById('form-login');
        const registerForm = document.getElementById('form-register');
        const tabLogin     = document.getElementById('tab-login');
        const tabRegister  = document.getElementById('tab-register');

        if (mode === 'register') {
            loginForm.classList.replace('active-form', 'hidden-form');
            registerForm.classList.replace('hidden-form', 'active-form');
            tabRegister.classList.replace('tab-inactive', 'tab-active');
            tabLogin.classList.replace('tab-active', 'tab-inactive');
        } else {
            registerForm.classList.replace('active-form', 'hidden-form');
            loginForm.classList.replace('hidden-form', 'active-form');
            tabLogin.classList.replace('tab-inactive', 'tab-active');
            tabRegister.classList.replace('tab-active', 'tab-inactive');
        }
    }

    function validateRegister(form) {
        const npm      = document.getElementById('reg-npm').value;
        const errorMsg = document.getElementById('npm-error');
        const year     = parseInt(npm.substring(0, 2));
        const back     = parseInt(npm.substring(7));

        if (year < 22 || year > 27 || back > 400 || isNaN(back)) {
            errorMsg.classList.remove('hidden');
            errorMsg.innerText = NPM_ERROR_MSG;
            return false;
        }
        return true;
    }
</script>

<?php require_once 'footer.php'; ?>