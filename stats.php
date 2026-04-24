<?php
// stats.php — Platform statistics (authenticated users only)
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once 'header2.php';
require_once 'db.php';

// Fetch aggregate stats
try {
    $r = $pdo->query("SELECT COUNT(*) FROM pengguna");
    $total_voters = (int)$r->fetchColumn();

    $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan");
    $total_sessions = (int)$r->fetchColumn();

    $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan WHERE status = 'active'");
    $active_sessions = (int)$r->fetchColumn();

    $r = $pdo->query("SELECT COUNT(*) FROM sesi_pemilihan WHERE status = 'completed'");
    $completed_sessions = (int)$r->fetchColumn();

    $r = $pdo->query("SELECT COUNT(DISTINCT voter_npm) FROM suara_saw");
    $total_votes = (int)$r->fetchColumn();

    $r = $pdo->query("SELECT COUNT(*) FROM kandidat");
    $total_candidates = (int)$r->fetchColumn();

    // Recent activity — last 5 completed sessions
    $r = $pdo->query("
        SELECT s.judul_sesi, s.waktu_selesai, COUNT(DISTINCT ss.voter_npm) as voters
        FROM sesi_pemilihan s
        LEFT JOIN suara_saw ss ON ss.sesi_id = s.id
        WHERE s.status = 'completed'
        GROUP BY s.id
        ORDER BY s.waktu_selesai DESC
        LIMIT 5
    ");
    $recent_sessions = $r->fetchAll();

    // Monthly activity (last 6 months)
    $r = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%b %Y') as month,
               COUNT(*) as count
        FROM sesi_pemilihan
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(created_at, '%Y-%m')
        ORDER BY created_at ASC
    ");
    $monthly = $r->fetchAll();

} catch (Exception $e) {
    $total_voters = $total_sessions = $active_sessions = $completed_sessions = $total_votes = $total_candidates = 0;
    $recent_sessions = $monthly = [];
}

$lang_stats = [
    'id' => [
        'title'       => 'Statistik Platform',
        'subtitle'    => 'Data agregat sistem pemilihan digital VOTE.HUB',
        'reg_voters'  => 'Pemilih Terdaftar',
        'total_sess'  => 'Total Sesi',
        'active_sess' => 'Sesi Aktif',
        'done_sess'   => 'Sesi Selesai',
        'votes_cast'  => 'Suara Tercatat',
        'candidates'  => 'Kandidat',
        'recent'      => 'Aktivitas Terkini',
        'session'     => 'Sesi',
        'voters'      => 'pemilih',
        'ended'       => 'Selesai',
        'no_recent'   => 'Belum ada sesi selesai.',
        'monthly'     => 'Sesi per Bulan',
        'back'        => 'Kembali ke Ballot',
        'live'        => 'Data Langsung',
    ],
    'en' => [
        'title'       => 'Platform Statistics',
        'subtitle'    => 'Aggregate data from the VOTE.HUB digital election system',
        'reg_voters'  => 'Registered Voters',
        'total_sess'  => 'Total Sessions',
        'active_sess' => 'Active Sessions',
        'done_sess'   => 'Completed Sessions',
        'votes_cast'  => 'Votes Cast',
        'candidates'  => 'Candidates',
        'recent'      => 'Recent Activity',
        'session'     => 'Session',
        'voters'      => 'voters',
        'ended'       => 'Ended',
        'no_recent'   => 'No completed sessions yet.',
        'monthly'     => 'Sessions per Month',
        'back'        => 'Back to Ballot',
        'live'        => 'Live Data',
    ],
];
$s = $lang_stats[current_lang()];

$stats_cards = [
    ['val' => $total_voters,      'label' => $s['reg_voters'],  'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'blue'],
    ['val' => $total_sessions,    'label' => $s['total_sess'],  'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 'color' => 'violet'],
    ['val' => $active_sessions,   'label' => $s['active_sess'], 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'green'],
    ['val' => $completed_sessions,'label' => $s['done_sess'],   'icon' => 'M5 13l4 4L19 7', 'color' => 'slate'],
    ['val' => $total_votes,       'label' => $s['votes_cast'],  'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'color' => 'orange'],
    ['val' => $total_candidates,  'label' => $s['candidates'],  'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color' => 'pink'],
];

$color_map = [
    'blue'   => ['bg' => 'bg-blue-50 dark:bg-blue-900/20',   'icon' => 'bg-blue-600',   'text' => 'text-blue-600 dark:text-blue-400',   'border' => 'border-blue-200 dark:border-blue-500/30'],
    'violet' => ['bg' => 'bg-violet-50 dark:bg-violet-900/20','icon' => 'bg-violet-600', 'text' => 'text-violet-600 dark:text-violet-400','border' => 'border-violet-200 dark:border-violet-500/30'],
    'green'  => ['bg' => 'bg-green-50 dark:bg-green-900/20', 'icon' => 'bg-green-600',  'text' => 'text-green-600 dark:text-green-400',  'border' => 'border-green-200 dark:border-green-500/30'],
    'slate'  => ['bg' => 'bg-slate-50 dark:bg-slate-800/60', 'icon' => 'bg-slate-700',  'text' => 'text-slate-700 dark:text-slate-300',  'border' => 'border-slate-200 dark:border-white/10'],
    'orange' => ['bg' => 'bg-orange-50 dark:bg-orange-900/20','icon' => 'bg-orange-500', 'text' => 'text-orange-600 dark:text-orange-400','border' => 'border-orange-200 dark:border-orange-500/30'],
    'pink'   => ['bg' => 'bg-pink-50 dark:bg-pink-900/20',   'icon' => 'bg-pink-600',   'text' => 'text-pink-600 dark:text-pink-400',    'border' => 'border-pink-200 dark:border-pink-500/30'],
];
?>

<style>
    @keyframes countUp { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform: translateY(0); } }
    .count-anim { animation: countUp 0.6s ease forwards; }
    .stat-card:hover .stat-val { transform: scale(1.05); }
    .stat-val { display: inline-block; transition: transform 0.2s ease; }
    @keyframes barGrow { from { width: 0 } }
    .bar-anim { animation: barGrow 1.2s ease forwards; }
</style>

<main class="min-h-screen bg-slate-50 dark:bg-slate-950 pb-32 transition-colors duration-500">

    <!-- Hero -->
    <section class="relative pt-36 pb-20 px-8 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[500px] bg-blue-50/60 dark:bg-blue-900/10 rounded-full blur-[120px] -z-10"></div>
        <div class="max-w-5xl mx-auto text-center reveal-pop">
            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 text-blue-600 dark:text-blue-400 mb-8 shadow-sm">
                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-[0.4em]"><?php echo $s['live']; ?></span>
            </div>
            <h1 class="text-slate-900 dark:text-white font-oswald text-6xl md:text-8xl uppercase tracking-tighter leading-[0.9] mb-6 transition-colors duration-500">
                <?php echo $s['title']; ?>
            </h1>
            <p class="text-slate-500 dark:text-slate-400 text-lg font-light max-w-xl mx-auto"><?php echo $s['subtitle']; ?></p>
        </div>
    </section>

    <!-- Stats Grid -->
    <section class="max-w-6xl mx-auto px-8 pb-16">
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            <?php foreach ($stats_cards as $i => $card):
                $c = $color_map[$card['color']];
            ?>
            <div class="stat-card group <?php echo $c['bg']; ?> border <?php echo $c['border']; ?> rounded-[2rem] p-6 md:p-8 transition-all duration-500 hover:shadow-xl hover:-translate-y-1 reveal-below">
                <div class="<?php echo $c['icon']; ?> w-12 h-12 rounded-2xl flex items-center justify-center text-white mb-5 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $card['icon']; ?>"></path></svg>
                </div>
                <p class="font-mono text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-[0.3em] mb-2"><?php echo $card['label']; ?></p>
                <p class="stat-val font-oswald text-4xl md:text-5xl <?php echo $c['text']; ?> count-anim tabular-nums" data-target="<?php echo $card['val']; ?>" style="animation-delay: <?php echo $i * 100; ?>ms">
                    <?php echo number_format($card['val']); ?>
                </p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Monthly Activity Chart -->
    <?php if (!empty($monthly)): ?>
    <section class="max-w-6xl mx-auto px-8 pb-16">
        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-[2rem] p-8 shadow-lg transition-colors duration-500 reveal-below">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="font-oswald text-3xl uppercase tracking-tight text-slate-900 dark:text-white transition-colors duration-500"><?php echo $s['monthly']; ?></h2>
                    <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mt-1">Last 6 Months</p>
                </div>
                <svg class="w-8 h-8 text-blue-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <canvas id="monthlyChart" height="80"></canvas>
        </div>
    </section>
    <?php endif; ?>

    <!-- Recent Sessions -->
    <section class="max-w-6xl mx-auto px-8 pb-16">
        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-[2rem] p-8 shadow-lg transition-colors duration-500 reveal-below">
            <h2 class="font-oswald text-3xl uppercase tracking-tight text-slate-900 dark:text-white mb-6 transition-colors duration-500"><?php echo $s['recent']; ?></h2>
            <?php if (!empty($recent_sessions)): ?>
            <div class="space-y-4">
                <?php
                $max_voters = max(array_column($recent_sessions, 'voters')) ?: 1;
                foreach ($recent_sessions as $rs):
                    $pct = ($rs['voters'] / $max_voters) * 100;
                ?>
                <div class="flex items-center gap-4 group">
                    <div class="w-2 h-2 bg-green-500 rounded-full shrink-0"></div>
                    <div class="flex-grow min-w-0">
                        <p class="font-oswald uppercase tracking-tight text-slate-800 dark:text-white text-lg truncate transition-colors duration-500"><?php echo htmlspecialchars($rs['judul_sesi']); ?></p>
                        <div class="mt-1.5 w-full h-1.5 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-blue-500 to-blue-400 rounded-full bar-anim" style="width:<?php echo $pct; ?>%"></div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="font-oswald text-xl text-blue-600 dark:text-blue-400"><?php echo $rs['voters']; ?></p>
                        <p class="font-mono text-[8px] text-slate-400 uppercase"><?php echo $s['voters']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-slate-400 font-mono text-[10px] uppercase tracking-widest"><?php echo $s['no_recent']; ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Back Link -->
    <div class="max-w-6xl mx-auto px-8 text-center reveal-pop">
        <a href="ballot.php" class="inline-flex items-center gap-3 px-8 py-4 border border-slate-300 dark:border-white/20 text-slate-600 dark:text-slate-400 hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 font-bold text-[10px] uppercase tracking-[0.3em] rounded-full transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <?php echo $s['back']; ?>
        </a>
    </div>
</main>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Animated number counter
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-target]').forEach(el => {
        const target = parseInt(el.dataset.target);
        if (!target) return;
        let start = 0;
        const duration = 1200;
        const step = target / (duration / 16);
        const timer = setInterval(() => {
            start = Math.min(start + step, target);
            el.textContent = Math.floor(start).toLocaleString();
            if (start >= target) clearInterval(timer);
        }, 16);
    });

    // Monthly chart
    <?php if (!empty($monthly)): ?>
    const ctx = document.getElementById('monthlyChart');
    if (ctx) {
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
        const textColor = isDark ? '#94a3b8' : '#64748b';
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($monthly, 'month')); ?>,
                datasets: [{
                    label: 'Sessions',
                    data: <?php echo json_encode(array_column($monthly, 'count')); ?>,
                    backgroundColor: 'rgba(14,165,233,0.7)',
                    borderColor: '#0ea5e9',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: textColor, font: { family: 'monospace', size: 10 } } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor, precision: 0, font: { family: 'monospace', size: 10 } } }
                }
            }
        });
    }
    <?php endif; ?>
});
</script>

<?php require_once 'footer.php'; ?>
