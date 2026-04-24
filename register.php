<?php
// register.php
require_once 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm   = $_POST['npm'];
    $email = $_POST['email'];

    if (strlen($npm) !== 10) {
        $error = current_lang() === 'en' ? "NPM must be exactly 10 digits." : "NPM harus tepat 10 digit.";
    } else {
        $depan    = substr($npm, 0, 2);
        $tengah   = substr($npm, 2, 5);
        $belakang = (int)substr($npm, 7);
        $kode_prodi_valid = "02050";

        if ($depan < 22 || $depan > 27) {
            $error = current_lang() === 'en'
                ? "Year ($depan) is not registered in the election system."
                : "Angkatan ($depan) tidak terdaftar dalam sistem pemilihan.";
        } elseif ($tengah !== $kode_prodi_valid) {
            $error = current_lang() === 'en'
                ? "Study Program code does not match."
                : "Kode Program Studi tidak sesuai.";
        } elseif ($belakang < 1 || $belakang > 400) {
            $error = current_lang() === 'en'
                ? "Student number ($belakang) out of range (Max 400)."
                : "Nomor urut mahasiswa ($belakang) diluar jangkauan (Maks 400).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = current_lang() === 'en' ? "Invalid email format." : "Format email tidak valid.";
        } else {
            $pin     = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $success = current_lang() === 'en'
                ? "A 6-digit PIN code has been generated for $npm."
                : "Kode PIN 6-digit telah di-generate untuk $npm.";
            header("refresh:2;url=verify.php?npm=$npm");
        }
    }
}
?>

<main class="relative min-h-screen flex items-center justify-center py-20 overflow-hidden">
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-30">
        <source src="cybss.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-white/75 dark:bg-black/80 z-10 transition-colors duration-500"></div>

    <div class="relative z-20 w-full max-w-lg px-6 reveal-pop">
        <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-white/10 backdrop-blur-3xl shadow-2xl bg-white/70 dark:bg-black/50 transition-colors duration-500">
            
            <div class="text-center mb-10">
                <h2 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tighter mb-2 transition-colors duration-500"><?php echo __t('reg_title'); ?></h2>
                <div class="h-px w-20 bg-brand-500 mx-auto mb-4"></div>
                <p class="font-mono text-[9px] text-slate-400 tracking-[0.3em] uppercase">Security Protocol v2.0</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-500/10 border-l-4 border-red-500 text-red-500 dark:text-red-400 p-4 rounded-r-xl mb-8 text-xs font-mono animate-pulse">
                    SYSTEM_ERROR: <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="bg-brand-500/10 border-l-4 border-brand-500 text-brand-500 p-4 rounded-r-xl mb-8 text-xs font-mono">
                    SUCCESS: <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-8">
                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('reg_npm_label'); ?></label>
                    <input type="text" name="npm" maxlength="10" required 
                           placeholder="2302050105"
                           class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-xl py-2 outline-none focus:border-brand-500 transition-all placeholder:text-slate-400">
                </div>

                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors"><?php echo __t('reg_email_label'); ?></label>
                    <input type="email" name="email" required 
                           placeholder="npm@student.univ.ac.id"
                           class="w-full bg-transparent border-b border-slate-300 dark:border-white/10 text-slate-900 dark:text-white font-mono text-xl py-2 outline-none focus:border-brand-500 transition-all placeholder:text-slate-400">
                </div>

                <button type="submit" class="w-full group relative overflow-hidden bg-slate-900 dark:bg-white text-white dark:text-black py-5 rounded-full font-bold text-[10px] tracking-[0.4em] uppercase transition-all hover:bg-blue-600 dark:hover:bg-blue-500 hover:text-white">
                    <span class="relative z-10"><?php echo __t('reg_submit'); ?></span>
                </button>
            </form>

            <div class="mt-12 text-center border-t border-slate-200 dark:border-white/10 pt-8 transition-colors duration-500">
                <p class="text-[10px] text-slate-500 font-mono tracking-widest uppercase mb-4"><?php echo __t('reg_already'); ?></p>
                <a href="login.php" class="text-slate-900 dark:text-white font-bold text-[10px] tracking-[0.2em] uppercase border-b border-brand-500 pb-1 hover:text-brand-500 transition-colors"><?php echo __t('reg_login'); ?></a>
            </div>
        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>