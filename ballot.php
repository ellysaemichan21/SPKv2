<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once 'header2.php';
require_once 'db.php';
?>

<main class="min-h-screen dark:bg-slate-950 transition-colors duration-500">

    <section class="relative pt-16 pb-24 px-8 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[600px] bg-blue-50/50 dark:bg-blue-900/10 rounded-full blur-[120px] -z-10"></div>
        <div class="max-w-7xl mx-auto text-center reveal-pop">
            <div class="inline-flex items-center gap-4 px-6 py-2 rounded-full bg-white dark:bg-slate-800/60 border border-blue-100 dark:border-blue-500/20 text-blue-600 dark:text-blue-400 mb-12 shadow-sm">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                <span class="text-[11px] font-black uppercase tracking-[0.4em]"><?php echo __t('ballot_badge'); ?></span>
            </div>
            <h1 class="text-slate-900 dark:text-white font-oswald text-7xl md:text-9xl uppercase tracking-tighter leading-[0.85] mb-12 transition-colors duration-500">
                <?php echo __t('ballot_hero_title'); ?> <br><span class="text-blue-600 dark:text-blue-400 font-light italic"><?php echo __t('ballot_hero_sub'); ?></span>
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-xl md:text-2xl font-light max-w-3xl mx-auto leading-relaxed mb-16 transition-colors duration-500">
                <?php echo __t('ballot_hero_desc'); ?>
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 pb-40">

        <div class="flex flex-col md:flex-row items-start md:items-center gap-6 mb-10 reveal-pop">
            <h2 class="text-slate-900 dark:text-white font-oswald text-5xl uppercase tracking-tighter whitespace-nowrap transition-colors duration-500">
                <?php echo __t('ballot_decision'); ?>
            </h2>
            <div class="flex-grow h-px bg-slate-200 dark:bg-white/10 transition-colors duration-500 hidden md:block"></div>

            <!-- Search Bar -->
            <div class="relative w-full md:w-72">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input
                    id="sessionSearch"
                    type="text"
                    placeholder="<?php echo current_lang() === 'id' ? 'Cari sesi...' : 'Search sessions...'; ?>"
                    class="w-full pl-11 pr-4 py-3 bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 text-slate-900 dark:text-white font-mono text-sm rounded-2xl outline-none focus:border-blue-500 transition-all"
                >
            </div>

            <span class="font-mono text-[10px] text-slate-400 dark:text-slate-500 uppercase tracking-[0.4em] transition-colors duration-500 hidden md:block">
                <?php echo __t('ballot_auth_level'); ?>
            </span>
        </div>

        <!-- CTA Banner -->
        <div class="mb-16 bg-blue-900/10 dark:bg-blue-950/40 border border-blue-500/30 rounded-[2.5rem] p-8 md:p-10 flex flex-col md:flex-row items-center justify-between backdrop-blur-md relative overflow-hidden group">
            <div class="absolute inset-0 bg-blue-500/5 translate-y-full group-hover:translate-y-0 transition-transform duration-700 ease-in-out z-0"></div>
            <div class="relative z-10 text-center md:text-left mb-6 md:mb-0">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse shadow-[0_0_10px_rgba(37,99,235,0.8)]"></div>
                    <span class="font-mono text-[9px] text-blue-400 uppercase tracking-[0.4em]"><?php echo __t('ballot_open_ch'); ?></span>
                </div>
                <h3 class="font-oswald text-3xl uppercase tracking-widest text-slate-900 dark:text-white transition-colors duration-500">
                    <?php echo __t('ballot_new_mission'); ?> <span class="text-blue-500 italic"><?php echo __t('ballot_new_mission_sub'); ?></span>
                </h3>
                <p class="font-mono text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-2 max-w-lg transition-colors duration-500">
                    <?php echo __t('ballot_submit_desc'); ?>
                </p>
            </div>
            <div class="relative z-10 shrink-0">
                <a href="request_session.php" class="inline-flex items-center gap-3 px-8 py-5 bg-blue-600 hover:bg-blue-500 text-white font-bold text-[10px] uppercase tracking-[0.4em] rounded-full transition-all shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:shadow-[0_0_40px_rgba(37,99,235,0.6)] hover:-translate-y-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <?php echo __t('ballot_build_event'); ?>
                </a>
            </div>
        </div>

        <!-- Statistics Access (ballot-only) -->
        <div class="mb-10 flex items-center justify-between gap-4 px-8 py-5 bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border border-slate-200/70 dark:border-white/10 rounded-[2rem] shadow-sm reveal-pop">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shrink-0 shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V7a2 2 0 012-2h10a2 2 0 012 2v10a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <p class="font-black text-[10px] uppercase tracking-[0.3em] text-blue-600 dark:text-blue-400"><?php echo current_lang() === 'id' ? 'Panel Data' : 'Data Panel'; ?></p>
                    <p class="text-slate-500 dark:text-slate-400 text-xs mt-0.5"><?php echo current_lang() === 'id' ? 'Lihat statistik & distribusi suara secara real-time.' : 'View real-time vote statistics & distribution.'; ?></p>
                </div>
            </div>
            <a href="stats.php" class="shrink-0 inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold text-[10px] uppercase tracking-[0.3em] rounded-xl transition-all shadow-md hover:shadow-blue-300 dark:hover:shadow-blue-800/50 hover:-translate-y-0.5">
                <?php echo current_lang() === 'id' ? 'Statistik' : 'Statistics'; ?>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
        </div>

        <!-- Session Grid -->
        <div id="sessionGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-12">

            <?php
            $stmt = $pdo->prepare("SELECT s.*, COUNT(DISTINCT ss.voter_npm) as live_voters FROM sesi_pemilihan s LEFT JOIN suara_saw ss ON ss.sesi_id = s.id WHERE s.status = 'active' AND s.tipe_akses = 'public' GROUP BY s.id ORDER BY s.created_at DESC");
            $stmt->execute();
            $approved_sessions = $stmt->fetchAll();

            if (count($approved_sessions) > 0):
                foreach ($approved_sessions as $session):
                    $end_ts = $session['waktu_selesai'] ? strtotime($session['waktu_selesai']) : null;
            ?>

            <div class="session-card group relative bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border-2 border-slate-200/60 dark:border-white/10 rounded-[3.5rem] p-10 transition-all duration-500 hover:border-blue-600 dark:hover:border-blue-500 hover:shadow-2xl hover:shadow-blue-100 dark:hover:shadow-blue-900/20 reveal-below flex flex-col h-full"
                 data-title="<?php echo strtolower(htmlspecialchars($session['judul_sesi'])); ?>">

                <div class="flex justify-between items-start mb-8">
                    <div class="w-16 h-16 bg-slate-900 dark:bg-blue-600 rounded-[1.5rem] flex items-center justify-center shadow-lg shrink-0 transition-colors duration-500">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-200 dark:border-green-500/30 rounded-md font-mono text-[8px] uppercase tracking-widest">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                            <?php echo __t('ballot_public_node'); ?>
                        </span>
                    </div>
                </div>

                <div class="space-y-4 flex-grow">
                    <span class="text-[11px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-[0.4em] block">
                        Event Node_#<?php echo $session['id']; ?>
                    </span>
                    <h3 class="text-slate-900 dark:text-white font-oswald text-4xl uppercase tracking-tighter leading-tight transition-colors duration-500">
                        <?php echo htmlspecialchars($session['judul_sesi']); ?>
                    </h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3 leading-relaxed mt-4 transition-colors duration-500">
                        <?php echo htmlspecialchars($session['deskripsi_cerita']); ?>
                    </p>
                </div>

                <!-- Live stats bar -->
                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-white/5 space-y-3">

                    <!-- Live Voter Count -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                            <span class="font-mono text-[8px] text-slate-400 uppercase tracking-widest"><?php echo current_lang() === 'id' ? 'Pemilih Aktif' : 'Live Voters'; ?></span>
                        </div>
                        <span class="live-voter-count font-oswald text-lg text-green-600 dark:text-green-400 tabular-nums" data-sesi-id="<?php echo $session['id']; ?>">
                            <?php echo (int)$session['live_voters']; ?>
                        </span>
                    </div>

                    <!-- Countdown Timer -->
                    <?php if ($end_ts): ?>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-3 h-3 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-mono text-[8px] text-slate-400 uppercase tracking-widest"><?php echo current_lang() === 'id' ? 'Berakhir Dalam' : 'Closes In'; ?></span>
                        </div>
                        <span class="countdown-timer font-mono text-[11px] font-bold text-orange-500 dark:text-orange-400 tabular-nums"
                              data-end="<?php echo $end_ts; ?>">
                            --:--:--
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="pt-6 mt-2">
                    <a href="dossier.php?event_id=<?php echo $session['id']; ?>"
                       class="block w-full py-6 rounded-2xl bg-slate-900 dark:bg-blue-600 text-white text-center font-bold text-[11px] uppercase tracking-[0.5em] hover:bg-blue-600 dark:hover:bg-blue-500 transition-all shadow-xl hover:shadow-blue-200 dark:hover:shadow-blue-900/40">
                        <?php echo __t('ballot_enter_room'); ?>
                    </a>
                </div>
            </div>

            <?php
                endforeach;
            else:
            ?>
            <div class="col-span-full flex flex-col items-center justify-center py-20 border-2 border-dashed border-slate-200 dark:border-white/10 rounded-[3rem] transition-colors duration-500">
                <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="font-oswald text-2xl text-slate-400 dark:text-slate-500 uppercase tracking-widest"><?php echo __t('ballot_no_active'); ?></p>
                <p class="font-mono text-[10px] text-slate-400 dark:text-slate-600 uppercase tracking-widest mt-2"><?php echo __t('ballot_waiting'); ?></p>
            </div>
            <?php endif; ?>

        </div>

        <!-- No results message (search) -->
        <div id="noSearchResults" class="hidden col-span-full text-center py-16">
            <p class="font-oswald text-2xl text-slate-400 dark:text-slate-500 uppercase tracking-widest">
                <?php echo current_lang() === 'id' ? 'Sesi Tidak Ditemukan' : 'No Sessions Found'; ?>
            </p>
            <p class="font-mono text-[10px] text-slate-400 uppercase tracking-widest mt-2">
                <?php echo current_lang() === 'id' ? 'Coba kata kunci lain.' : 'Try a different keyword.'; ?>
            </p>
        </div>

    </section>
</main>

<script>
// ─── COUNTDOWN TIMERS ─────────────────────────────────────────
function updateCountdowns() {
    const now = Math.floor(Date.now() / 1000);
    document.querySelectorAll('.countdown-timer').forEach(el => {
        const end = parseInt(el.dataset.end);
        const diff = end - now;
        if (diff <= 0) {
            el.textContent = '<?php echo current_lang() === 'id' ? 'BERAKHIR' : 'ENDED'; ?>';
            el.classList.add('text-red-500', 'dark:text-red-400');
            el.classList.remove('text-orange-500', 'dark:text-orange-400');
        } else {
            const h = Math.floor(diff / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            el.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        }
    });
}
setInterval(updateCountdowns, 1000);
updateCountdowns();

// ─── LIVE VOTER COUNT POLLING (every 15s) ────────────────────
function pollVoterCounts() {
    fetch('api_live.php?type=session_counts')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;
            document.querySelectorAll('.live-voter-count').forEach(el => {
                const id = el.dataset.sesiId;
                if (data.counts[id] !== undefined) {
                    const newVal = data.counts[id];
                    const oldVal = parseInt(el.textContent);
                    if (newVal !== oldVal) {
                        el.textContent = newVal;
                        el.classList.add('scale-110');
                        setTimeout(() => el.classList.remove('scale-110'), 300);
                    }
                }
            });
        })
        .catch(() => {});
}
setInterval(pollVoterCounts, 15000);

// ─── SESSION SEARCH / FILTER ──────────────────────────────────
const searchInput = document.getElementById('sessionSearch');
const noResults   = document.getElementById('noSearchResults');

if (searchInput) {
    searchInput.addEventListener('input', () => {
        const q = searchInput.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.session-card');
        let visible = 0;
        cards.forEach(card => {
            const title = card.dataset.title || '';
            if (title.includes(q)) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });
        noResults.style.display = visible === 0 ? 'block' : 'none';
    });
}
</script>

<?php require_once 'footer2.php'; ?>