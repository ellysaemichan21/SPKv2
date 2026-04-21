<?php
session_start();
// If admin is already logged in, redirect straight to dashboard
if (isset($_SESSION['admin_active'])) {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Secure Admin Terminal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono { font-family: 'Space Mono', monospace; }
        
        /* Tactical Dot Background */
        .bg-grid {
            background-image: radial-gradient(#1e293b 1px, transparent 1px);
            background-size: 30px 30px;
        }

        /* Focus glow for inputs */
        input:focus {
            box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.1);
        }
    </style>
</head>
<body class="antialiased bg-grid min-h-screen flex items-center justify-center p-6">

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl h-[500px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md">
        
        <div class="bg-black/60 backdrop-blur-2xl border border-white/10 p-12 rounded-[3.5rem] shadow-2xl">
            
            <div class="text-center mb-12">
                <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(37,99,235,0.3)]">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h2 class="font-oswald text-4xl uppercase tracking-tighter">Admin <span class="text-blue-500 italic">Terminal.</span></h2>
                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-[0.4em] mt-3">Level: Superadmin Authorization</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="mb-8 p-4 bg-red-500/10 border border-red-500/20 rounded-xl text-center">
                    <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest">
                        <?php 
                            if($_GET['error'] == 'wrong_password') echo "Invalid Security Key";
                            elseif($_GET['error'] == 'user_not_found') echo "Identity Not Recognized";
                            else echo "Authentication Failed";
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <form action="proses_admin_login.php" method="POST" class="space-y-10" autocomplete="off">
                
                <input type="text" name="fake_email" style="display:none" aria-hidden="true">
                <input type="password" name="fake_pass" style="display:none" aria-hidden="true">

                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.5em] mb-4 transition-colors group-focus-within:text-blue-400">Administrator ID</label>
                    <input type="text" name="username" required autocomplete="off"
                           class="w-full bg-white/5 border-b border-white/10 py-3 px-1 text-white outline-none focus:border-blue-500 transition-all font-mono text-lg">
                </div>
                
                <div class="group">
                    <label class="block font-mono text-[9px] text-slate-500 uppercase tracking-[0.5em] mb-4 transition-colors group-focus-within:text-blue-400">Security Key</label>
                    <input type="password" name="password" required autocomplete="new-password"
                           class="w-full bg-white/5 border-b border-white/10 py-3 px-1 text-white outline-none focus:border-blue-500 transition-all tracking-[0.8em] text-lg">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-white text-black py-5 rounded-full font-bold text-[10px] tracking-[0.5em] uppercase hover:bg-blue-600 hover:text-white transition-all shadow-xl shadow-blue-500/5">
                        Initialize Access
                    </button>
                </div>
            </form>

            <div class="mt-14 pt-8 border-t border-white/5 text-center flex flex-col gap-4">
                <a href="login.php" class="text-slate-600 text-[9px] font-mono uppercase tracking-widest hover:text-slate-300 transition-colors">Return to Public Node</a>
                <p class="text-[8px] text-slate-800 font-mono uppercase tracking-widest">Encrypted via SHA-512 Terminal v4.0</p>
            </div>

        </div>

        <p class="mt-10 text-center text-slate-700 font-mono text-[9px] uppercase tracking-[0.8em]">VOTE.HUB GLOBAL PROTECTION</p>
    </div>

</body>
</html>