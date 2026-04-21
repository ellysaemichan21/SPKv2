<?php
session_start();

// Security Check
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

require_once 'header2.php';
require_once 'db.php';
?>

<main class="min-h-screen bg-dot-pattern">

    <section class="relative pt-48 pb-24 px-8 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[600px] bg-blue-50/50 rounded-full blur-[120px] -z-10"></div>

        <div class="max-w-7xl mx-auto text-center reveal-pop">
            <div class="inline-flex items-center gap-4 px-6 py-2 rounded-full bg-white border border-blue-100 text-blue-600 mb-12 shadow-sm">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                <span class="text-[11px] font-black uppercase tracking-[0.4em]">Bilik Suara Terverifikasi</span>
            </div>
            
            <h1 class="text-slate-900 font-oswald text-7xl md:text-9xl uppercase tracking-tighter leading-[0.85] mb-12">
                Suara Anda, <br><span class="text-blue-600 font-light italic">Masa Depan Kita.</span>
            </h1>
            
            <p class="text-slate-600 text-xl md:text-2xl font-light max-w-3xl mx-auto leading-relaxed mb-16">
                Identitas Anda telah divalidasi dengan sukses. Kami menjamin kerahasiaan penuh atas pilihan Anda.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pb-40">

        <div class="flex items-center gap-8 mb-20 reveal-pop">
            <h2 class="text-slate-900 font-oswald text-5xl uppercase tracking-tighter whitespace-nowrap">
                Decision Branches
            </h2>
            <div class="flex-grow h-px bg-slate-200"></div>
            <span class="font-mono text-[10px] text-slate-400 uppercase tracking-[0.4em]">
                Auth_Level: Global
            </span>
        </div>

        <div class="mb-16 bg-blue-900/10 border border-blue-500/30 rounded-[2.5rem] p-8 md:p-10 flex flex-col md:flex-row items-center justify-between backdrop-blur-md relative overflow-hidden group">
            
            <div class="absolute inset-0 bg-blue-500/5 translate-y-full group-hover:translate-y-0 transition-transform duration-700 ease-in-out z-0"></div>

            <div class="relative z-10 text-center md:text-left mb-6 md:mb-0">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(37,99,235,0.8)]"></div>
                    <span class="font-mono text-[9px] text-blue-400 uppercase tracking-[0.4em]">Open Channel</span>
                </div>
                <h3 class="font-oswald text-3xl uppercase tracking-widest text-white">Inisiasi <span class="text-blue-500 italic">Misi Baru.</span></h3>
                <p class="font-mono text-[10px] text-slate-400 uppercase tracking-widest mt-2 max-w-lg">
                    Submit a new tactical node for Commander Authorization. All proposals are subject to security review before public broadcast.
                </p>
            </div>

            <div class="relative z-10 shrink-0">
                <a href="request_session.php" class="inline-flex items-center gap-3 px-8 py-5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-[10px] uppercase tracking-[0.4em] rounded-full transition-all shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:shadow-[0_0_40px_rgba(37,99,235,0.6)] hover:-translate-y-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Build Mega-Event
                </a>
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">

            <?php
            // NEW BRAIN: Pulling from sesi_pemilihan where public and active
            $stmt = $pdo->prepare("SELECT * FROM sesi_pemilihan WHERE status = 'active' AND tipe_akses = 'public' ORDER BY created_at DESC");
            $stmt->execute();
            $approved_sessions = $stmt->fetchAll();

            if (count($approved_sessions) > 0):
                foreach ($approved_sessions as $session):
            ?>

            <div class="group relative bg-white border-2 border-slate-200/60 rounded-[3.5rem] p-10 transition-all duration-500 hover:border-blue-600 hover:shadow-2xl hover:shadow-blue-100 reveal-below flex flex-col h-full">
                
                <div class="flex justify-between items-start mb-8">
                    <div class="w-16 h-16 bg-slate-900 rounded-[1.5rem] flex items-center justify-center shadow-lg shrink-0">
                        <?php if ($session['tipe_akses'] === 'public'): ?>
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                            </svg>
                        <?php else: ?>
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <div class="text-right">
                        <?php if ($session['tipe_akses'] === 'public'): ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-600 border border-green-200 rounded-md font-mono text-[8px] uppercase tracking-widest">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                Public Node
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-orange-50 text-orange-600 border border-orange-200 rounded-md font-mono text-[8px] uppercase tracking-widest">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Private Node
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="space-y-4 flex-grow">
                    <span class="text-[11px] font-black text-blue-600 uppercase tracking-[0.4em] block">
                        Event Node_#<?php echo $session['id']; ?>
                    </span>

                    <h3 class="text-slate-900 font-oswald text-4xl uppercase tracking-tighter leading-tight">
                        <?php echo htmlspecialchars($session['judul_sesi']); ?>
                    </h3>
                    
                    <p class="text-sm text-slate-500 line-clamp-3 leading-relaxed mt-4">
                        <?php echo htmlspecialchars($session['deskripsi_cerita']); ?>
                    </p>
                </div>

                <div class="pt-8 mt-6 border-t border-slate-100">
                    <a href="dossier.php?event_id=<?php echo $session['id']; ?>"
                       class="block w-full py-6 rounded-2xl bg-slate-900 text-white text-center font-bold text-[11px] uppercase tracking-[0.5em] hover:bg-blue-600 transition-all shadow-xl hover:shadow-blue-200">
                        Enter Election Room
                    </a>
                </div>
            </div>

            <?php 
                endforeach; 
            else: 
            ?>

            <div class="col-span-full flex flex-col items-center justify-center py-20 border-2 border-dashed border-slate-200 rounded-[3rem]">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <p class="font-oswald text-2xl text-slate-400 uppercase tracking-widest">
                    No Active Broadcasts
                </p>
                <p class="font-mono text-[10px] text-slate-400 uppercase tracking-widest mt-2">
                    Waiting for Commander Authorization
                </p>
            </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php require_once 'footer2.php'; ?>