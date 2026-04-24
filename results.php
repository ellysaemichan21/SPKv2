<?php
session_start();
// Security Check
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once 'db.php';
require_once 'header2.php';
?>
<style>
@media print {
    header, footer, nav, .no-print { display: none !important; }
    body { background: white !important; color: black !important; }
    .dark\:bg-slate-950 { background: white !important; }
    .bg-slate-900 { background: #1e293b !important; }
    .print-break { page-break-before: always; }
}
.print-btn {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 100;
}
</style>
<?php

// Fetch all COMPLETED events
try {
    $stmt = $pdo->prepare("
    SELECT * FROM sesi_pemilihan 
    WHERE status = 'completed' 
    AND show_result = 'show' 
    AND (result_time IS NULL OR NOW() >= result_time)
    ORDER BY waktu_selesai DESC
");
    $stmt->execute();
    $completed_sessions = $stmt->fetchAll();
} catch (PDOException $e) {
    $completed_sessions = [];
}
?>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<main class="min-h-screen dark:bg-slate-950 pb-32 transition-colors duration-500">
    <!-- Page Nav Bar -->
    <nav class="border-b border-slate-200 dark:border-white/10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md sticky top-[73px] z-40 shadow-sm transition-colors duration-500">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
                <h1 class="font-oswald text-2xl uppercase tracking-widest text-slate-800 dark:text-white transition-colors duration-500">
                    <?php echo __t('results_nav_title'); ?> <span class="text-green-600 dark:text-green-400 italic"><?php echo __t('results_nav_sub'); ?></span>
                </h1>
            </div>
            <a href="ballot.php" class="font-mono text-[10px] text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 uppercase tracking-widest font-bold transition-colors">
                <?php echo __t('results_return'); ?>
            </a>
        </div>
    </nav>

    <section class="max-w-5xl mx-auto px-6 pt-16">
        <div class="text-center mb-16 reveal-pop">
            <h1 class="text-slate-900 dark:text-white font-oswald text-5xl md:text-7xl uppercase tracking-tighter leading-[0.9] mb-4 transition-colors duration-500">
                <?php echo __t('results_title'); ?> <span class="text-green-600 dark:text-green-400 italic"><?php echo __t('results_title_sub'); ?></span>
            </h1>
            <p class="font-mono text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-[0.3em] font-bold">
                <?php echo __t('results_subtitle'); ?>
            </p>
        </div>

        <div class="space-y-12">
            <?php if (count($completed_sessions) > 0): ?>
                <?php foreach ($completed_sessions as $sesi): ?>
                    
                    <div class="bg-white dark:bg-slate-900/60 dark:backdrop-blur-xl border border-slate-200 dark:border-white/10 rounded-[2.5rem] p-8 md:p-12 shadow-xl reveal-below transition-colors duration-500">
                        <!-- Event Header -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4 border-b border-slate-100 dark:border-white/10 pb-6">
                            <div>
                                <span class="inline-block px-3 py-1 bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 rounded-md font-mono text-[8px] uppercase tracking-widest mb-2 transition-colors duration-500">
                                    <?php echo __t('results_event_node'); ?><?php echo $sesi['id']; ?>
                                </span>
                                <h3 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 dark:text-white transition-colors duration-500"><?php echo htmlspecialchars($sesi['judul_sesi']); ?></h3>
                            </div>
                            <div class="text-left md:text-right">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest"><?php echo __t('results_concluded'); ?></p>
                                <p class="font-bold text-slate-700 dark:text-slate-200 font-mono text-sm transition-colors duration-500"><?php echo date('d M Y - H:i', strtotime($sesi['waktu_selesai'])); ?></p>
                            </div>
                        </div>

                        <?php
                        $stmt_saw = $pdo->prepare("
                            SELECT 
                                k.id,
                                k.nama_kandidat,
                                k.foto,
                                COUNT(s.id) as total_evaluations,
                                COALESCE(AVG(s.final_saw_score), 0) as avg_saw_score,
                                COALESCE(AVG(s.c1_score), 0) as avg_c1,
                                COALESCE(AVG(s.c2_score), 0) as avg_c2,
                                COALESCE(AVG(s.c3_score), 0) as avg_c3,
                                COALESCE(AVG(s.c4_score), 0) as avg_c4,
                                COALESCE(AVG(s.c5_score), 0) as avg_c5
                            FROM kandidat k
                            LEFT JOIN suara_saw s ON s.kandidat_id = k.id
                            WHERE k.sesi_id = ?
                            GROUP BY k.id, k.nama_kandidat, k.foto
                            ORDER BY avg_saw_score DESC
                        ");
                        $stmt_saw->execute([$sesi['id']]);
                        $results = $stmt_saw->fetchAll();

                        $stmt_total = $pdo->prepare("SELECT COUNT(DISTINCT voter_npm) as total FROM suara_saw WHERE sesi_id = ?");
                        $stmt_total->execute([$sesi['id']]);
                        $total_evaluators = $stmt_total->fetch()['total'] ?? 0;
                        ?>

                        <!-- Session Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-2xl p-4 border border-slate-100 dark:border-white/10 transition-colors duration-500">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1"><?php echo __t('results_evaluators'); ?></p>
                                <p class="font-oswald text-3xl text-slate-900 dark:text-white transition-colors duration-500"><?php echo $total_evaluators; ?></p>
                            </div>
                            <div class="bg-slate-50 dark:bg-slate-800/60 rounded-2xl p-4 border border-slate-100 dark:border-white/10 transition-colors duration-500">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1"><?php echo __t('results_candidates'); ?></p>
                                <p class="font-oswald text-3xl text-slate-900 dark:text-white transition-colors duration-500"><?php echo count($results); ?></p>
                            </div>
                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-4 border border-blue-100 dark:border-blue-500/20 col-span-2 md:col-span-1 transition-colors duration-500">
                                <p class="font-mono text-[9px] text-blue-500 dark:text-blue-400 uppercase tracking-widest mb-1"><?php echo __t('results_method'); ?></p>
                                <p class="font-oswald text-xl text-blue-700 dark:text-blue-300 transition-colors duration-500">SAW (Simple Additive Weighting)</p>
                            </div>
                        </div>

                        <!-- Leaderboard -->
                        <div class="space-y-6">
                            <?php foreach ($results as $rank => $res): ?>
                                <?php 
                                $avg_score = round($res['avg_saw_score'], 2);
                                $score_pct = min(100, $avg_score);
                                $is_winner = ($rank === 0 && $avg_score > 0);
                                
                                $card_border = $is_winner 
                                    ? 'border-green-200 dark:border-green-500/30 bg-green-50/50 dark:bg-green-900/10' 
                                    : 'border-slate-100 dark:border-white/10 bg-white dark:bg-slate-800/40';
                                $bar_gradient = $is_winner ? 'from-green-500 to-emerald-400' : 'from-blue-500 to-blue-400';
                                $rank_bg = $is_winner ? 'bg-green-500 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300';
                                ?>
                                
                                <div class="border <?php echo $card_border; ?> rounded-2xl p-6 transition-all hover:shadow-lg">
                                    <!-- Rank + Name + Score -->
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-10 h-10 <?php echo $rank_bg; ?> rounded-xl flex items-center justify-center font-oswald text-lg font-bold shrink-0">
                                            <?php echo $rank + 1; ?>
                                        </div>
                                        
                                        <?php if ($res['foto']): ?>
                                            <div class="w-12 h-12 rounded-xl overflow-hidden border-2 border-white dark:border-white/10 shadow-md shrink-0">
                                                <img src="uploads/<?php echo htmlspecialchars($res['foto']); ?>" alt="Foto" class="w-full h-full object-cover">
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex-grow">
                                            <h4 class="font-oswald text-2xl uppercase tracking-tight text-slate-800 dark:text-white leading-tight transition-colors duration-500">
                                                <?php if($is_winner) echo '👑 '; ?>
                                                <?php echo htmlspecialchars($res['nama_kandidat']); ?>
                                            </h4>
                                            <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest">
                                                <?php echo $res['total_evaluations']; ?> <?php echo __t('results_evaluation_s'); ?>
                                            </p>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <span class="font-oswald text-3xl <?php echo $is_winner ? 'text-green-600 dark:text-green-400' : 'text-blue-600 dark:text-blue-400'; ?> tabular-nums"><?php echo number_format($avg_score, 2); ?></span>
                                            <span class="font-mono text-[10px] text-slate-400 ml-1">/ 100</span>
                                        </div>
                                    </div>

                                    <!-- SAW Score Bar -->
                                    <div class="w-full h-3 bg-slate-100 dark:bg-slate-700 rounded-full overflow-hidden mb-4">
                                        <div class="h-full bg-gradient-to-r <?php echo $bar_gradient; ?> rounded-full transition-all duration-1000 ease-out" style="width: <?php echo $score_pct; ?>%;"></div>
                                    </div>

                                    <!-- Criteria Breakdown -->
                                    <div class="grid grid-cols-5 gap-2">
                                        <?php
                                        $criteria = [
                                            ['label' => 'C1 · Visi',  'val' => $res['avg_c1'], 'weight' => '30%'],
                                            ['label' => 'C2 · Lead',  'val' => $res['avg_c2'], 'weight' => '25%'],
                                            ['label' => 'C3 · Integ', 'val' => $res['avg_c3'], 'weight' => '20%'],
                                            ['label' => 'C4 · Komm',  'val' => $res['avg_c4'], 'weight' => '15%'],
                                            ['label' => 'C5 · Exp',   'val' => $res['avg_c5'], 'weight' => '10%'],
                                        ];
                                        foreach ($criteria as $c):
                                            $c_pct = ($c['val'] / 5) * 100;
                                        ?>
                                        <div class="bg-slate-50 dark:bg-slate-700/60 rounded-xl p-3 text-center border border-slate-100 dark:border-white/10 transition-colors duration-500">
                                            <p class="font-mono text-[8px] text-slate-400 uppercase tracking-widest mb-1"><?php echo $c['label']; ?></p>
                                            <p class="font-oswald text-lg text-slate-800 dark:text-white transition-colors duration-500"><?php echo number_format($c['val'], 1); ?></p>
                                            <div class="w-full h-1.5 bg-slate-200 dark:bg-slate-600 rounded-full overflow-hidden mt-1.5">
                                                <div class="h-full bg-blue-400 rounded-full" style="width: <?php echo $c_pct; ?>%"></div>
                                            </div>
                                            <p class="font-mono text-[7px] text-slate-400 mt-1"><?php echo $c['weight']; ?></p>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if ($is_winner): ?>
                                    <div class="mt-4 pt-4 border-t border-green-200 dark:border-green-500/20 flex items-center gap-2">
                                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                        <p class="font-mono text-[9px] text-green-600 dark:text-green-400 uppercase tracking-widest font-bold"><?php echo __t('results_winner'); ?></p>
                                    </div>
                                    <?php endif; ?>
                                </div>

                            <?php endforeach; ?>
                        </div>

                        <!-- SAW Formula Reference -->
                        <div class="mt-10 pt-8 border-t border-slate-100 dark:border-white/10">
                            <div class="bg-slate-900 dark:bg-black/60 text-white rounded-2xl p-6 border border-white/5">
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    <p class="font-mono text-[9px] text-blue-400 uppercase tracking-widest font-bold">SAW Formula Reference</p>
                                </div>
                                <div class="grid md:grid-cols-2 gap-4 font-mono text-xs text-slate-300">
                                    <div>
                                        <p class="text-slate-500 text-[9px] uppercase tracking-widest mb-2">Normalization</p>
                                        <code class="text-blue-300">r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>ij</sub>)</code>
                                        <p class="text-slate-500 mt-1 text-[10px]">max value = 5 for all criteria</p>
                                    </div>
                                    <div>
                                        <p class="text-slate-500 text-[9px] uppercase tracking-widest mb-2">Final Score</p>
                                        <code class="text-blue-300">V<sub>i</sub> = Σ w<sub>j</sub> · r<sub>ij</sub></code>
                                        <p class="text-slate-500 mt-1 text-[10px]">W = [30, 25, 20, 15, 10] → max = 100</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="py-20 text-center border-2 border-dashed border-slate-200 dark:border-white/10 rounded-[3rem] transition-colors duration-500">
                    <p class="font-oswald text-2xl text-slate-400 dark:text-slate-500 uppercase tracking-widest"><?php echo __t('results_no_completed'); ?></p>
                    <p class="font-mono text-[10px] text-slate-400 dark:text-slate-600 uppercase tracking-widest mt-2"><?php echo __t('results_check_back'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Chart Section -->
    <?php if (!empty($completed_sessions)): ?>
    <section class="max-w-5xl mx-auto px-6 pb-24 no-print">
        <div class="flex items-center gap-6 mb-10">
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 dark:text-white whitespace-nowrap transition-colors duration-500">
                <?php echo current_lang() === 'id' ? 'Visualisasi' : 'Visualization'; ?>
                <span class="text-blue-600 dark:text-blue-400 italic"><?php echo current_lang() === 'id' ? 'Skor SAW' : 'SAW Scores'; ?></span>
            </h2>
            <div class="flex-grow h-px bg-slate-200 dark:bg-white/10"></div>
        </div>

        <div class="space-y-10">
        <?php
        $chart_idx = 0;
        foreach ($completed_sessions as $sesi):
            $stmt_chart = $pdo->prepare("
                SELECT k.nama_kandidat,
                       COALESCE(AVG(s.final_saw_score), 0) as avg_saw,
                       COALESCE(AVG(s.c1_score), 0) as c1,
                       COALESCE(AVG(s.c2_score), 0) as c2,
                       COALESCE(AVG(s.c3_score), 0) as c3,
                       COALESCE(AVG(s.c4_score), 0) as c4,
                       COALESCE(AVG(s.c5_score), 0) as c5
                FROM kandidat k
                LEFT JOIN suara_saw s ON s.kandidat_id = k.id
                WHERE k.sesi_id = ?
                GROUP BY k.id, k.nama_kandidat
                ORDER BY avg_saw DESC
            ");
            $stmt_chart->execute([$sesi['id']]);
            $chart_data = $stmt_chart->fetchAll();
            if (empty($chart_data)) continue;
            $chart_idx++;
        ?>
        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-[2rem] p-8 shadow-lg transition-colors duration-500">
            <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-2">Event Node #<?php echo $sesi['id']; ?></p>
            <h3 class="font-oswald text-2xl uppercase tracking-tight text-slate-800 dark:text-white mb-6 transition-colors duration-500"><?php echo htmlspecialchars($sesi['judul_sesi']); ?></h3>
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Bar Chart: Final Scores -->
                <div>
                    <p class="font-mono text-[9px] text-blue-500 uppercase tracking-widest mb-3"><?php echo current_lang() === 'id' ? 'Perbandingan Skor Final' : 'Final Score Comparison'; ?></p>
                    <canvas id="barChart_<?php echo $chart_idx; ?>" height="160"
                            data-labels='<?php echo json_encode(array_column($chart_data, 'nama_kandidat')); ?>'
                            data-values='<?php echo json_encode(array_map(fn($r) => round((float)$r['avg_saw'],2), $chart_data)); ?>'></canvas>
                </div>
                <!-- Radar Chart: Top 3 Candidates Criteria -->
                <div>
                    <p class="font-mono text-[9px] text-violet-500 uppercase tracking-widest mb-3"><?php echo current_lang() === 'id' ? 'Profil Kriteria SAW' : 'SAW Criteria Profile'; ?></p>
                    <canvas id="radarChart_<?php echo $chart_idx; ?>" height="160"
                            data-candidates='<?php echo json_encode(array_slice($chart_data, 0, 3)); ?>'></canvas>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</main>

<!-- Floating Print Button -->
<?php if (!empty($completed_sessions)): ?>
<button onclick="window.print()" class="print-btn no-print inline-flex items-center gap-2 px-5 py-4 bg-slate-900 dark:bg-blue-600 text-white font-bold text-[9px] uppercase tracking-widest rounded-2xl shadow-2xl hover:bg-blue-600 dark:hover:bg-blue-500 hover:-translate-y-1 transition-all">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
    <?php echo current_lang() === 'id' ? 'Ekspor PDF' : 'Export PDF'; ?>
</button>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor   = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const textColor   = isDark ? '#94a3b8' : '#64748b';
    const tooltipBg   = isDark ? '#1e293b' : '#f8fafc';
    const tooltipText = isDark ? '#f1f5f9' : '#0f172a';

    const COLORS = ['#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#06b6d4'];

    // ─── BAR CHARTS ───
    document.querySelectorAll('[id^="barChart_"]').forEach(canvas => {
        const labels = JSON.parse(canvas.dataset.labels);
        const values = JSON.parse(canvas.dataset.values);
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: labels.map((_, i) => COLORS[i % COLORS.length] + 'cc'),
                    borderColor:     labels.map((_, i) => COLORS[i % COLORS.length]),
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: tooltipBg,
                        titleColor: tooltipText,
                        bodyColor: tooltipText,
                        borderColor: isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)',
                        borderWidth: 1,
                        callbacks: { label: ctx => ` SAW Score: ${ctx.raw.toFixed(2)} / 100` }
                    }
                },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: textColor, font: { family: 'monospace', size: 9 }, maxRotation: 20 } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor, font: { family: 'monospace', size: 9 } }, min: 0, max: 100 }
                }
            }
        });
    });

    // ─── RADAR CHARTS ───
    document.querySelectorAll('[id^="radarChart_"]').forEach(canvas => {
        const candidates = JSON.parse(canvas.dataset.candidates);
        const criteria = ['C1 Visi (30%)', 'C2 Lead (25%)', 'C3 Integ (20%)', 'C4 Komm (15%)', 'C5 Exp (10%)'];
        new Chart(canvas, {
            type: 'radar',
            data: {
                labels: criteria,
                datasets: candidates.map((cand, i) => ({
                    label: cand.nama_kandidat,
                    data: [
                        parseFloat(cand.c1) * 20,
                        parseFloat(cand.c2) * 20,
                        parseFloat(cand.c3) * 20,
                        parseFloat(cand.c4) * 20,
                        parseFloat(cand.c5) * 20,
                    ],
                    borderColor: COLORS[i % COLORS.length],
                    backgroundColor: COLORS[i % COLORS.length] + '22',
                    borderWidth: 2,
                    pointBackgroundColor: COLORS[i % COLORS.length],
                    pointRadius: 4,
                }))
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { color: textColor, font: { family: 'monospace', size: 9 }, boxWidth: 10 } },
                    tooltip: { backgroundColor: tooltipBg, titleColor: tooltipText, bodyColor: tooltipText }
                },
                scales: {
                    r: {
                        min: 0, max: 100,
                        angleLines:  { color: gridColor },
                        grid:        { color: gridColor },
                        pointLabels: { color: textColor, font: { family: 'monospace', size: 9 } },
                        ticks:       { color: textColor, backdropColor: 'transparent', stepSize: 25, font: { size: 8 } }
                    }
                }
            }
        });
    });
});
</script>

<?php require_once 'footer2.php'; ?>