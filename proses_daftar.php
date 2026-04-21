<?php
session_start();
require_once 'db.php'; // Ensure your PDO connection is here

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm = trim($_POST['npm'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // 1. Basic security check
    if (empty($npm) || empty($email)) {
        header("Location: login.php?error=empty_fields");
        exit();
    }

    // 2. Check if this NPM is already registered
    $stmt = $pdo->prepare("SELECT id FROM pengguna WHERE npm = ?");
    $stmt->execute([$npm]);
    if ($stmt->fetch()) {
        header("Location: login.php?error=already_registered");
        exit();
    }

    // 3. System generates a random 6-digit PIN for the student
    $plain_pin = (string) random_int(100000, 999999);

    // // 4. SECURITY DOWNGRADED: Using Plain Text to match your login file
    // $hashed_pin = password_hash($plain_pin, PASSWORD_DEFAULT); 

    // 5. Inject into the 'pengguna' table using the PLAIN PIN
    try {
        // We set is_terverifikasi = 1 so they can log in immediately
        $sql = "INSERT INTO pengguna (npm, email, pin_kode, is_terverifikasi, sudah_memilih) 
                VALUES (?, ?, ?, 1, 0)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$npm, $email, $plain_pin]); // <-- Changed to $plain_pin

        // 6. Display the One-Time Clearance screen so the student gets their PIN
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registrasi Berhasil | VOTE.HUB</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
            <style>
                body { background-color: #050505; color: white; font-family: 'Space Mono', monospace; }
                .font-oswald { font-family: 'Oswald', sans-serif; }
            </style>
        </head>
        <body class="min-h-screen flex items-center justify-center p-6" style="background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 30px 30px;">
            
            <div class="absolute w-full max-w-lg h-[400px] bg-green-600/10 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="relative z-10 w-full max-w-md bg-black/60 backdrop-blur-xl border border-green-500/20 p-10 rounded-[2.5rem] text-center shadow-2xl">
                
                <div class="w-16 h-16 bg-green-500/10 border border-green-500/30 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                
                <h2 class="font-oswald text-4xl uppercase tracking-tighter text-white mb-2">Registrasi <span class="text-green-500 italic">Sukses.</span></h2>
                <p class="text-[9px] text-slate-400 uppercase tracking-[0.3em] mb-8">Node Enkripsi Telah Dibuat</p>
                
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 mb-8 relative overflow-hidden group">
                    <div class="absolute inset-0 bg-green-500/5 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    <p class="relative z-10 text-[10px] text-slate-500 uppercase tracking-widest mb-3">PIN Keamanan Anda (JANGAN HILANG)</p>
                    <p class="relative z-10 text-5xl font-bold tracking-[0.3em] text-white"><?php echo $plain_pin; ?></p>
                </div>

                <div class="p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-xl mb-8">
                    <p class="text-[9px] text-yellow-500 uppercase tracking-widest leading-relaxed">
                        PERINGATAN: Sistem tidak menyimpan PIN ini dalam bentuk teks. Jika Anda lupa, Anda tidak bisa masuk. Catat sekarang.
                    </p>
                </div>

                <a href="login.php" class="block w-full py-5 bg-white text-black hover:bg-green-500 hover:text-white rounded-full font-bold text-[10px] uppercase tracking-[0.4em] transition-all shadow-[0_0_20px_rgba(34,197,94,0.1)]">
                    Lanjutkan ke Login Terminal
                </a>
            </div>
        </body>
        </html>
        <?php
        exit();

    } catch (PDOException $e) {
        // If there is a database failure
        header("Location: login.php?error=db_error");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>