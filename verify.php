<?php
// verify.php
require_once 'header.php';
$npm = $_GET['npm'] ?? ''; // Get NPM from URL to know who is verifying
?>

<style>
    .pin-input {
        width: 3.5rem;
        height: 5rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1rem;
        text-align: center;
        font-size: 2rem;
        color: white;
        font-family: 'Space Mono', monospace;
        transition: all 0.3s ease;
    }
    .pin-input:focus {
        border-color: #38bdf8;
        background: rgba(56, 189, 248, 0.1);
        outline: none;
        box-shadow: 0 0 20px rgba(56, 189, 248, 0.2);
    }
</style>

<main class="relative min-h-screen flex items-center justify-center bg-black overflow-hidden">
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover opacity-30">
        <source src="cybss.mp4" type="video/mp4">
    </video>

    <div class="relative z-20 w-full max-w-lg px-6 text-center reveal-pop">
        <div class="glass-base p-12 rounded-[3rem] border border-white/10 backdrop-blur-3xl">
            
            <div class="mb-10">
                <div class="w-16 h-16 bg-brand-500/10 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h2 class="text-white font-oswald text-4xl uppercase tracking-tighter">Verifikasi Keamanan</h2>
                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-[0.3em] mt-2">NPM: <?php echo htmlspecialchars($npm); ?></p>
            </div>

            <form action="proses_verifikasi.php" method="POST">
                <input type="hidden" name="npm" value="<?php echo $npm; ?>">
                
                <div class="flex gap-3 justify-center mb-10">
                    <input type="text" name="p1" maxlength="1" class="pin-input" autofocus>
                    <input type="text" name="p2" maxlength="1" class="pin-input">
                    <input type="text" name="p3" maxlength="1" class="pin-input">
                    <input type="text" name="p4" maxlength="1" class="pin-input">
                    <input type="text" name="p5" maxlength="1" class="pin-input">
                    <input type="text" name="p6" maxlength="1" class="pin-input">
                </div>

                <button type="submit" class="w-full bg-white text-black py-5 rounded-full font-bold text-[10px] tracking-[0.4em] uppercase hover:bg-brand-500 hover:text-white transition-all shadow-xl">
                    Finalisasi Verifikasi
                </button>
            </form>

            <p class="mt-8 text-slate-600 text-[9px] font-mono uppercase tracking-widest">
                Tidak menerima kode? <a href="#" class="text-brand-400 hover:text-white transition-colors">Kirim Ulang</a>
            </p>
        </div>
    </div>
</main>

<script>
    // AUTO-FOCUS NEXT INPUT LOGIC
    const inputs = document.querySelectorAll('.pin-input');
    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
</script>

<?php require_once 'footer.php'; ?>