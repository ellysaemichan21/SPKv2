<?php
session_start();

// Security Check
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

// 1. CATCH THE EVENT ID FROM THE URL
$event_id = $_GET['event_id'] ?? null;

if (!$event_id) {
    header("Location: ballot.php");
    exit();
}

// 2. FETCH THE EVENT DATA
$stmt_event = $pdo->prepare("SELECT * FROM sesi_pemilihan WHERE id = ? AND status = 'active'");
$stmt_event->execute([$event_id]);
$event = $stmt_event->fetch();

if (!$event) {
    header("Location: ballot.php");
    exit();
}
// ==========================================
// THE BOUNCER: PRIVATE COHORT CHECK
// ==========================================
if ($event['tipe_akses'] === 'private') {
    $voter_npm = $_SESSION['voter_npm'] ?? '';
    $unlocked_nodes = $_SESSION['unlocked_nodes'] ?? [];
    
    // Private nodes must be entered via the unlock search/code flow first.
    if (!in_array((int)$event_id, array_map('intval', $unlocked_nodes), true)) {
        header("Location: ballot.php?error=invalid_code");
        exit();
    }

    // Check if their NPM is in the vault for this specific session
    $stmt_check = $pdo->prepare("SELECT id FROM voter_whitelist WHERE sesi_id = ? AND voter_npm = ?");
    $stmt_check->execute([$event_id, $voter_npm]);
    $is_whitelisted = $stmt_check->fetch();

    if (!$is_whitelisted) {
        // Kick them out. They have the code, but they aren't on the guest list.
        header("Location: ballot.php?error=not_on_whitelist");
        exit();
    }
}

// 3. FETCH ALL CANDIDATES
$stmt_kandidat = $pdo->prepare("SELECT * FROM kandidat WHERE sesi_id = ?");
$stmt_kandidat->execute([$event_id]);
$kandidats = $stmt_kandidat->fetchAll();

require_once 'header2.php'; 
?>

<main class="min-h-screen bg-dot-pattern dark:bg-slate-950 pb-32 relative transition-colors duration-500">

    <nav class="border-b border-slate-200 dark:border-white/10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-[73px] z-40 shadow-sm transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="ballot.php" class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div class="w-px h-6 bg-slate-200 dark:bg-white/10 mx-2"></div>
                <h1 class="font-oswald text-xl uppercase tracking-widest text-slate-800 dark:text-white transition-colors duration-500">Room <span class="text-blue-600 dark:text-blue-400 italic">#<?php echo $event['id']; ?></span></h1>
            </div>
            <div class="font-mono text-[10px] text-blue-600 dark:text-blue-400 uppercase tracking-[0.3em] font-bold flex items-center gap-2">
                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                Secure Viewing
            </div>
        </div>
    </nav>

    <section class="relative pt-20 pb-16 px-8 overflow-hidden border-b border-slate-200 dark:border-white/10 bg-white/50 dark:bg-slate-900/30 backdrop-blur-sm transition-colors duration-500">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[400px] bg-blue-50/50 dark:bg-blue-900/10 rounded-full blur-[100px] -z-10"></div>
        <div class="max-w-5xl mx-auto text-center reveal-pop">
            <h1 class="text-slate-900 dark:text-white font-oswald text-5xl md:text-7xl uppercase tracking-tighter leading-[0.9] mb-8 transition-colors duration-500">
                <?php echo htmlspecialchars($event['judul_sesi']); ?>
            </h1>
            <p class="text-slate-600 dark:text-slate-300 text-lg md:text-xl font-light max-w-3xl mx-auto leading-relaxed transition-colors duration-500">
                <?php echo nl2br(htmlspecialchars($event['deskripsi_cerita'])); ?>
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pt-20">
        
        <div class="flex items-center gap-8 mb-16 reveal-pop">
            <h2 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tighter whitespace-nowrap transition-colors duration-500">
                <?php echo current_lang() === 'id' ? 'Kontestan Aktif' : 'Active Contenders'; ?>
            </h2>
            <div class="flex-grow h-px bg-slate-200 dark:bg-white/10 transition-colors duration-500"></div>
            <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-[0.4em] transition-colors duration-500">
                <?php echo count($kandidats); ?> Nodes Found
            </span>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php if (count($kandidats) > 0): ?>
                <?php foreach ($kandidats as $index => $kan): ?>

                <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl hover:border-blue-300 dark:hover:border-blue-500/40 transition-all duration-500 flex flex-col h-full reveal-below">
                    
                    <div class="flex justify-between items-start mb-6">
                        <div class="w-24 h-24 rounded-2xl overflow-hidden border-4 border-white shadow-lg bg-slate-100 shrink-0">
                            <?php if ($kan['foto']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($kan['foto']); ?>" alt="Foto" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-4 py-2 bg-slate-900 text-white rounded-xl font-oswald text-lg uppercase tracking-widest">
                                #<?php echo $index + 1; ?>
                            </span>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-slate-900 dark:text-white font-oswald text-3xl uppercase tracking-tighter leading-tight mb-2 transition-colors duration-500">
                            <?php echo htmlspecialchars($kan['nama_kandidat']); ?>
                        </h3>
                        <p class="font-mono text-[10px] text-blue-600 font-bold uppercase tracking-widest bg-blue-50 inline-block px-3 py-1 rounded-md line-clamp-1">
                            "<?php echo htmlspecialchars($kan['tagline']); ?>"
                        </p>
                    </div>

                    <div id="vault_visi_<?php echo $kan['id']; ?>" class="hidden"><?php echo nl2br(htmlspecialchars($kan['visi'])); ?></div>
                    <div id="vault_misi_<?php echo $kan['id']; ?>" class="hidden"><?php echo nl2br(htmlspecialchars($kan['misi'])); ?></div>
                    <div id="vault_foto_<?php echo $kan['id']; ?>" class="hidden"><?php echo $kan['foto'] ? 'uploads/'.htmlspecialchars($kan['foto']) : ''; ?></div>

                    <div class="mt-auto pt-6 flex flex-col gap-3">
                        
                        <button 
                            onclick="openFullDossier('<?php echo $kan['id']; ?>', '<?php echo addslashes($kan['nama_kandidat']); ?>', '<?php echo addslashes($kan['tagline']); ?>')" 
                            class="w-full py-4 rounded-2xl border-2 border-blue-100 text-blue-600 font-bold text-[10px] uppercase tracking-[0.4em] hover:bg-blue-50 transition-all flex justify-center items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                            <?php echo current_lang() === 'id' ? 'Eksplorasi Data' : 'Explore Data'; ?>
                        </button>

                        <button type="button" onclick="openImpressionModal(<?php echo $kan['id']; ?>, '<?php echo addslashes($kan['nama_kandidat']); ?>')" 
                            class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold font-mono text-[10px] uppercase tracking-widest hover:bg-blue-500 transition-all">
                            <?php echo current_lang() === 'id' ? 'Pilih Kandidat' : 'Select Candidate'; ?>
                        </button>
                    </div>

                </div>

                <?php endforeach; ?>
            <?php else: ?>
                <?php endif; ?>
        </div>
    </section>

    <div id="dossier_modal" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300 flex items-center justify-center px-4 py-6 bg-slate-900/40 backdrop-blur-md">
        
        <div class="bg-white w-full max-w-6xl h-full max-h-[90vh] rounded-[3rem] shadow-2xl flex flex-col md:flex-row overflow-hidden relative transform scale-95 transition-transform duration-300" id="dossier_modal_content">
            
            <button onclick="closeFullDossier()" class="absolute top-6 right-6 w-12 h-12 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-full flex items-center justify-center transition-colors z-20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="w-full md:w-2/5 bg-slate-50 border-r border-slate-200 p-10 flex flex-col items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-blue-500/5 blur-3xl -z-10"></div>
                
                <div id="modal_photo_container" class="w-48 h-48 md:w-64 md:h-64 rounded-full overflow-hidden border-8 border-white shadow-2xl mb-8 bg-slate-200">
                    <img id="modal_photo" src="" alt="Kandidat" class="w-full h-full object-cover hidden">
                    <div id="modal_photo_fallback" class="w-full h-full flex items-center justify-center text-slate-400">
                         <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>

                <div class="text-center w-full">
                    <h2 id="modal_name" class="text-slate-900 font-oswald text-4xl md:text-5xl uppercase tracking-tighter leading-tight mb-4">Name</h2>
                    <p id="modal_tagline" class="font-mono text-xs text-blue-600 font-bold uppercase tracking-widest bg-blue-100/50 inline-block px-4 py-2 rounded-lg border border-blue-100">Tagline</p>
                </div>
            </div>

            <div class="w-full md:w-3/5 p-10 md:p-16 overflow-y-auto custom-scrollbar flex flex-col">
                
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <h3 class="font-oswald text-2xl uppercase tracking-widest text-slate-400">Visi <span class="text-slate-800">(Vision)</span></h3>
                    </div>
                    <p id="modal_visi" class="text-slate-700 text-lg md:text-xl font-light leading-relaxed"></p>
                </div>

                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-slate-800 rounded-full"></div>
                        <h3 class="font-oswald text-2xl uppercase tracking-widest text-slate-400">Misi <span class="text-slate-800">(Mission)</span></h3>
                    </div>
                    <div id="modal_misi" class="text-slate-700 text-base leading-relaxed space-y-4"></div>
                </div>

                <div class="mt-auto pt-8 border-t border-slate-100">
                    <button id="modal_vote_btn" onclick="" class="w-full py-6 rounded-2xl bg-blue-600 text-white font-bold text-sm uppercase tracking-[0.5em] hover:bg-blue-700 transition-all shadow-xl hover:shadow-blue-500/30 hover:-translate-y-1">
                        Otorisasi Suara Kandidat Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// VOTE CONFIRMATION / IMPRESSION MODAL (Removed old SweetAlert version)

// FULL DOSSIER MODAL LOGIC
function openFullDossier(id, name, tagline) {
    // 1. Grab the safe hidden data
    const visiHTML = document.getElementById('vault_visi_' + id).innerHTML;
    const misiHTML = document.getElementById('vault_misi_' + id).innerHTML;
    const fotoURL = document.getElementById('vault_foto_' + id).innerHTML;

    // 2. Inject it into the Modal
    document.getElementById('modal_name').innerText = name;
    document.getElementById('modal_tagline').innerText = '"' + tagline + '"';
    document.getElementById('modal_visi').innerHTML = visiHTML;
    document.getElementById('modal_misi').innerHTML = misiHTML;

    // 3. Handle the Photo
    const photoImg = document.getElementById('modal_photo');
    const photoFallback = document.getElementById('modal_photo_fallback');
    if (fotoURL.trim() !== "") {
        photoImg.src = fotoURL;
        photoImg.classList.remove('hidden');
        photoFallback.classList.add('hidden');
    } else {
        photoImg.src = "";
        photoImg.classList.add('hidden');
        photoFallback.classList.remove('hidden');
    }

    // 4. Update the Vote Button inside the Modal
    const modalBtn = document.getElementById('modal_vote_btn');
    // We pass the parameters back to openImpressionModal() with quotes
    modalBtn.setAttribute('onclick', `openImpressionModal('${id}', '${name}')`);

    // 5. Animate the Modal In
    const modal = document.getElementById('dossier_modal');
    const content = document.getElementById('dossier_modal_content');
    
    modal.classList.remove('hidden');
    // Tiny delay to allow display:block to apply before animating opacity
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        content.classList.remove('scale-95');
    }, 10);
}

function closeFullDossier() {
    const modal = document.getElementById('dossier_modal');
    const content = document.getElementById('dossier_modal_content');
    
    modal.classList.add('opacity-0');
    content.classList.add('scale-95');
    
    // Wait for animation to finish before hiding completely
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<!-- ═══════════════════════════════════════════════════════════ -->
<!-- SAW EVALUATION MODAL — Multi-Criteria Decision Support    -->
<!-- ═══════════════════════════════════════════════════════════ -->
<div id="impressionModal" class="fixed inset-0 z-[60] flex items-center justify-center hidden bg-black/85 backdrop-blur-md p-4">
    <div class="bg-slate-950 border border-white/10 w-full max-w-xl rounded-[2rem] shadow-2xl shadow-blue-900/20 transform transition-all duration-300 scale-95 opacity-0 max-h-[95vh] overflow-y-auto custom-scrollbar-dark" id="modalContent">
        
        <!-- Modal Header -->
        <div class="sticky top-0 z-10 bg-slate-950/95 backdrop-blur-md px-8 pt-8 pb-5 border-b border-white/5">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-oswald text-2xl uppercase text-white tracking-wider">SAW <span class="text-blue-400 italic">Evaluation.</span></h2>
                    <p class="font-mono text-[9px] text-slate-500 uppercase tracking-[0.3em] mt-1">Multi-Criteria Decision Support</p>
                </div>
                <button type="button" onclick="closeImpressionModal()" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 text-slate-400 hover:text-white hover:bg-white/10 transition-all flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <form action="process_vote.php" method="POST" id="voteForm" class="px-8 pb-8">
            <input type="hidden" name="kandidat_id" id="modal_kandidat_id" value="">
            
            <!-- Target Info -->
            <div class="my-6 p-4 bg-blue-500/5 border border-blue-500/20 rounded-xl">
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest">Evaluating Target:</p>
                <p id="modal_kandidat_name" class="font-oswald text-xl text-white uppercase tracking-tight mt-1"></p>
            </div>

            <!-- Weight Legend -->
            <div class="mb-6 p-4 bg-white/[0.02] border border-white/5 rounded-xl">
                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest mb-3">SAW Weight Distribution</p>
                <div class="flex flex-wrap gap-2">
                    <span class="px-2 py-1 bg-blue-500/10 border border-blue-500/20 rounded-md font-mono text-[9px] text-blue-400">C1: 30%</span>
                    <span class="px-2 py-1 bg-blue-500/10 border border-blue-500/20 rounded-md font-mono text-[9px] text-blue-400">C2: 25%</span>
                    <span class="px-2 py-1 bg-blue-500/10 border border-blue-500/20 rounded-md font-mono text-[9px] text-blue-400">C3: 20%</span>
                    <span class="px-2 py-1 bg-blue-500/10 border border-blue-500/20 rounded-md font-mono text-[9px] text-blue-400">C4: 15%</span>
                    <span class="px-2 py-1 bg-blue-500/10 border border-blue-500/20 rounded-md font-mono text-[9px] text-blue-400">C5: 10%</span>
                </div>
            </div>

            <!-- Criteria Grid -->
            <div class="space-y-4 mb-8">

                <!-- C1: Visi & Misi -->
                <div class="group p-4 bg-white/[0.03] border border-white/5 rounded-xl hover:border-blue-500/30 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center font-mono text-[10px] text-blue-400 font-bold">C1</div>
                            <div>
                                <p class="text-white text-sm font-semibold">Visi & Misi</p>
                                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Vision & Mission Clarity</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-600/20 text-blue-400 rounded font-mono text-[9px] font-bold">30%</span>
                    </div>
                    <select name="c1" required class="w-full bg-slate-900 border border-white/10 rounded-lg px-4 py-3 text-white text-sm font-mono outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition-all appearance-none cursor-pointer saw-select">
                        <option value="" disabled selected class="text-slate-500">— Pilih Penilaian —</option>
                        <option value="5">5 — Sangat Baik</option>
                        <option value="4">4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang</option>
                        <option value="1">1 — Sangat Kurang</option>
                    </select>
                </div>

                <!-- C2: Kepemimpinan -->
                <div class="group p-4 bg-white/[0.03] border border-white/5 rounded-xl hover:border-blue-500/30 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center font-mono text-[10px] text-blue-400 font-bold">C2</div>
                            <div>
                                <p class="text-white text-sm font-semibold">Kepemimpinan</p>
                                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Leadership Quality</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-600/20 text-blue-400 rounded font-mono text-[9px] font-bold">25%</span>
                    </div>
                    <select name="c2" required class="w-full bg-slate-900 border border-white/10 rounded-lg px-4 py-3 text-white text-sm font-mono outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition-all appearance-none cursor-pointer saw-select">
                        <option value="" disabled selected class="text-slate-500">— Pilih Penilaian —</option>
                        <option value="5">5 — Sangat Baik</option>
                        <option value="4">4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang</option>
                        <option value="1">1 — Sangat Kurang</option>
                    </select>
                </div>

                <!-- C3: Integritas -->
                <div class="group p-4 bg-white/[0.03] border border-white/5 rounded-xl hover:border-blue-500/30 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center font-mono text-[10px] text-blue-400 font-bold">C3</div>
                            <div>
                                <p class="text-white text-sm font-semibold">Integritas</p>
                                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Integrity & Honesty</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-600/20 text-blue-400 rounded font-mono text-[9px] font-bold">20%</span>
                    </div>
                    <select name="c3" required class="w-full bg-slate-900 border border-white/10 rounded-lg px-4 py-3 text-white text-sm font-mono outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition-all appearance-none cursor-pointer saw-select">
                        <option value="" disabled selected class="text-slate-500">— Pilih Penilaian —</option>
                        <option value="5">5 — Sangat Baik</option>
                        <option value="4">4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang</option>
                        <option value="1">1 — Sangat Kurang</option>
                    </select>
                </div>

                <!-- C4: Komunikasi -->
                <div class="group p-4 bg-white/[0.03] border border-white/5 rounded-xl hover:border-blue-500/30 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center font-mono text-[10px] text-blue-400 font-bold">C4</div>
                            <div>
                                <p class="text-white text-sm font-semibold">Komunikasi</p>
                                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Communication Skills</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-600/20 text-blue-400 rounded font-mono text-[9px] font-bold">15%</span>
                    </div>
                    <select name="c4" required class="w-full bg-slate-900 border border-white/10 rounded-lg px-4 py-3 text-white text-sm font-mono outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition-all appearance-none cursor-pointer saw-select">
                        <option value="" disabled selected class="text-slate-500">— Pilih Penilaian —</option>
                        <option value="5">5 — Sangat Baik</option>
                        <option value="4">4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang</option>
                        <option value="1">1 — Sangat Kurang</option>
                    </select>
                </div>

                <!-- C5: Pengalaman Organisasi -->
                <div class="group p-4 bg-white/[0.03] border border-white/5 rounded-xl hover:border-blue-500/30 transition-all">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/10 border border-blue-500/30 rounded-lg flex items-center justify-center font-mono text-[10px] text-blue-400 font-bold">C5</div>
                            <div>
                                <p class="text-white text-sm font-semibold">Pengalaman Organisasi</p>
                                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Organizational Experience</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 bg-blue-600/20 text-blue-400 rounded font-mono text-[9px] font-bold">10%</span>
                    </div>
                    <select name="c5" required class="w-full bg-slate-900 border border-white/10 rounded-lg px-4 py-3 text-white text-sm font-mono outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 transition-all appearance-none cursor-pointer saw-select">
                        <option value="" disabled selected class="text-slate-500">— Pilih Penilaian —</option>
                        <option value="5">5 — Sangat Baik</option>
                        <option value="4">4 — Baik</option>
                        <option value="3">3 — Cukup</option>
                        <option value="2">2 — Kurang</option>
                        <option value="1">1 — Sangat Kurang</option>
                    </select>
                </div>
            </div>

            <!-- Live Score Preview -->
            <div class="mb-6 p-4 bg-slate-900 border border-white/10 rounded-xl">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Estimated SAW Score</p>
                        <p class="font-mono text-[9px] text-slate-600 mt-0.5">Formula: Σ (Ci / 5) × Wi</p>
                    </div>
                    <div class="text-right">
                        <span id="liveScore" class="font-oswald text-3xl text-blue-400 tabular-nums">0.00</span>
                        <span class="font-mono text-[10px] text-slate-500 ml-1">/ 100</span>
                    </div>
                </div>
                <div class="mt-3 w-full h-2 bg-white/5 rounded-full overflow-hidden">
                    <div id="liveScoreBar" class="h-full bg-gradient-to-r from-blue-600 to-blue-400 rounded-full transition-all duration-500 ease-out" style="width: 0%"></div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" id="sawSubmitBtn" class="w-full py-5 bg-blue-600 text-white rounded-xl font-bold font-mono text-[11px] uppercase tracking-widest hover:bg-blue-500 transition-all shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:shadow-[0_0_40px_rgba(37,99,235,0.5)] hover:-translate-y-0.5 disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-none" disabled>
                <span class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Submit SAW Evaluation
                </span>
            </button>
        </form>
    </div>
</div>

<style>
    /* Dark scrollbar for SAW modal */
    .custom-scrollbar-dark::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar-dark::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar-dark::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    .custom-scrollbar-dark::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

    /* Custom dropdown arrow for SAW selects */
    .saw-select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
        padding-right: 40px;
    }
    .saw-select option { background: #0f172a; color: #f1f5f9; padding: 8px; }
</style>

<script>
function openImpressionModal(id, name) {
    const modal = document.getElementById('impressionModal');
    const content = document.getElementById('modalContent');
    
    // Inject the specific candidate data into the form
    document.getElementById('modal_kandidat_id').value = id;
    document.getElementById('modal_kandidat_name').innerText = name;
    
    // Reset all selects
    document.querySelectorAll('#voteForm select').forEach(s => s.selectedIndex = 0);
    updateLiveScore();
    
    // Close the dossier modal if open
    closeFullDossier();

    // Animate opening
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeImpressionModal() {
    const modal = document.getElementById('impressionModal');
    const content = document.getElementById('modalContent');
    
    // Animate closing
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    setTimeout(() => { modal.classList.add('hidden'); }, 200);
}

// ─── LIVE SAW SCORE CALCULATOR ──────────────────────────────
function updateLiveScore() {
    const weights = { c1: 30, c2: 25, c3: 20, c4: 15, c5: 10 };
    const maxVal = 5;
    let total = 0;
    let allFilled = true;

    for (const [key, weight] of Object.entries(weights)) {
        const select = document.querySelector(`select[name="${key}"]`);
        const val = parseInt(select?.value) || 0;
        if (!val) allFilled = false;
        total += (val / maxVal) * weight;
    }

    // Update the display
    document.getElementById('liveScore').textContent = total.toFixed(2);
    document.getElementById('liveScoreBar').style.width = total + '%';

    // Enable/disable submit based on whether all criteria are filled
    const submitBtn = document.getElementById('sawSubmitBtn');
    submitBtn.disabled = !allFilled;
}

// Attach event listeners to all SAW selects
document.querySelectorAll('#voteForm select').forEach(select => {
    select.addEventListener('change', updateLiveScore);
});
</script>

<?php require_once 'footer2.php'; ?>