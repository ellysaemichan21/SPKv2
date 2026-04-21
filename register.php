<?php
// register.php
require_once 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm = $_POST['npm'];
    $email = $_POST['email'];

    // --- LOGIKA VALIDASI NPM KETAT ---
    // Pastikan panjang NPM tepat 10 digit
    if (strlen($npm) !== 10) {
        $error = "NPM harus tepat 10 digit.";
    } else {
        $depan  = substr($npm, 0, 2);   // Digit 1-2 (Tahun)
        $tengah = substr($npm, 2, 5);   // Digit 3-7 (Kode Prodi)
        $belakang = (int)substr($npm, 7); // Digit 8-10 (No Urut)

        $kode_prodi_valid = "02050"; // Sesuaikan dengan kode kampusmu

        if ($depan < 22 || $depan > 27) {
            $error = "Angkatan ($depan) tidak terdaftar dalam sistem pemilihan.";
        } elseif ($tengah !== $kode_prodi_valid) {
            $error = "Kode Program Studi tidak sesuai.";
        } elseif ($belakang < 1 || $belakang > 400) {
            $error = "Nomor urut mahasiswa ($belakang) diluar jangkauan (Maks 400).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Format email tidak valid.";
        } else {
            // GENERATE 6 DIGIT PIN
            $pin = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // DISINI: Masukkan ke Tabel 'pengguna'
            // require_once 'db.php';
            // $stmt = $pdo->prepare("INSERT INTO pengguna (npm, email, pin_kode) VALUES (?, ?, ?)");
            // $stmt->execute([$npm, $email, $pin]);
            
            $success = "Kode PIN 6-digit telah di-generate untuk $npm.";
            // Redirect ke halaman verifikasi
            header("refresh:2;url=verify.php?npm=$npm");
        }
    }
}
?>

<main class="relative min-h-screen flex items-center justify-center py-20 overflow-hidden">
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover z-0 opacity-40">
        <source src="cybss.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-black/80 z-10"></div>

    <div class="relative z-20 w-full max-w-lg px-6 reveal-pop">
        <div class="glass-base p-10 rounded-[2.5rem] border border-white/10 backdrop-blur-3xl shadow-2xl">
            
            <div class="text-center mb-10">
                <h2 class="text-white font-oswald text-4xl uppercase tracking-tighter mb-2">Registrasi Pemilih</h2>
                <div class="h-px w-20 bg-brand-500 mx-auto mb-4"></div>
                <p class="font-mono text-[9px] text-slate-400 tracking-[0.3em] uppercase">Security Protocol v2.0</p>
            </div>

            <?php if($error): ?>
                <div class="bg-red-500/10 border-l-4 border-red-500 text-red-400 p-4 rounded-r-xl mb-8 text-xs font-mono animate-pulse">
                    SYSTEM_ERROR: <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="bg-brand-500/10 border-l-4 border-brand-500 text-brand-400 p-4 rounded-r-xl mb-8 text-xs font-mono">
                    SUCCESS: <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-8">
                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors">Nomor Pokok Mahasiswa (10 Digit)</label>
                    <input type="text" name="npm" maxlength="10" required 
                           placeholder="2302050105"
                           class="w-full bg-white/5 border-b border-white/10 text-white font-mono text-xl py-2 outline-none focus:border-brand-500 transition-all placeholder:text-slate-800">
                </div>

                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em] mb-3 group-focus-within:text-brand-400 transition-colors">Email Institusi</label>
                    <input type="email" name="email" required 
                           placeholder="nim@student.univ.ac.id"
                           class="w-full bg-white/5 border-b border-white/10 text-white font-mono text-xl py-2 outline-none focus:border-brand-500 transition-all placeholder:text-slate-800">
                </div>

                <button type="submit" class="w-full group relative overflow-hidden bg-white text-black py-5 rounded-full font-bold text-[10px] tracking-[0.4em] uppercase transition-all hover:shadow-[0_0_30px_rgba(255,255,255,0.3)]">
                    <span class="relative z-10">Request PIN Akses</span>
                    <div class="absolute inset-0 bg-brand-500 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                </button>
            </form>

            <div class="mt-12 text-center border-t border-white/5 pt-8">
                <p class="text-[10px] text-slate-600 font-mono tracking-widest uppercase mb-4">Sudah terverifikasi?</p>
                <a href="login.php" class="text-white font-bold text-[10px] tracking-[0.2em] uppercase border-b border-brand-500 pb-1 hover:text-brand-400 transition-colors">Login Ke Panel</a>
            </div>
        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>