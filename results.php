<?php
session_start();
// Security Check
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once 'db.php';
require_once 'header2.php';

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
<main class="min-h-screen bg-dot-pattern pb-32">
    <nav class="border-b border-slate-200 bg-white/80 backdrop-blur-md sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(34,197,94,0.6)]"></div>
                <h1 class="font-oswald text-2xl uppercase tracking-widest text-slate-800">SAW <span class="text-green-600 italic">Results.</span></h1>
            </div>
            <a href="ballot.php" class="font-mono text-[10px] text-slate-500 hover:text-blue-600 uppercase tracking-widest font-bold transition-colors">
                Return to Active Ballot
            </a>
        </div>
    </nav>

    <section class="max-w-5xl mx-auto px-6 pt-20">
        <div class="text-center mb-16 reveal-pop">
            <h1 class="text-slate-900 font-oswald text-5xl md:text-7xl uppercase tracking-tighter leading-[0.9] mb-4">
                SAW <span class="text-green-600 italic">Leaderboard.</span>
            </h1>
            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-[0.3em] font-bold">
                Multi-Criteria Decision Support — Ranked by Average Weighted Score
            </p>
        </div>

        <div class="space-y-12">
            <?php if (count($completed_sessions) > 0): ?>
                <?php foreach ($completed_sessions as $sesi): ?>
                    
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 md:p-12 shadow-xl reveal-below">
                        <!-- Event Header -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4 border-b border-slate-100 pb-6">
                            <div>
                                <span class="inline-block px-3 py-1 bg-slate-100 text-slate-500 rounded-md font-mono text-[8px] uppercase tracking-widest mb-2">Event Node: #<?php echo $sesi['id']; ?></span>
                                <h3 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900"><?php echo htmlspecialchars($sesi['judul_sesi']); ?></h3>
                            </div>
                            <div class="text-left md:text-right">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest">Concluded On</p>
                                <p class="font-bold text-slate-700 font-mono text-sm"><?php echo date('d M Y - H:i', strtotime($sesi['waktu_selesai'])); ?></p>
                            </div>
                        </div>

                        <?php
                        // ═══════════════════════════════════════════════════
                        // SAW SCORING: Rank by AVERAGE final_saw_score
                        // Winner = highest avg SAW score, NOT most votes
                        // ═══════════════════════════════════════════════════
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

                        // Get total evaluators for this session
                        $stmt_total = $pdo->prepare("SELECT COUNT(DISTINCT voter_npm) as total FROM suara_saw WHERE sesi_id = ?");
                        $stmt_total->execute([$sesi['id']]);
                        $total_evaluators = $stmt_total->fetch()['total'] ?? 0;
                        ?>

                        <!-- Session Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-10">
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Total Evaluators</p>
                                <p class="font-oswald text-3xl text-slate-900"><?php echo $total_evaluators; ?></p>
                            </div>
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Candidates</p>
                                <p class="font-oswald text-3xl text-slate-900"><?php echo count($results); ?></p>
                            </div>
                            <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100 col-span-2 md:col-span-1">
                                <p class="font-mono text-[9px] text-blue-500 uppercase tracking-widest mb-1">Method</p>
                                <p class="font-oswald text-xl text-blue-700">SAW (Simple Additive Weighting)</p>
                            </div>
                        </div>

                        <!-- Leaderboard -->
                        <div class="space-y-6">
                            <?php foreach ($results as $rank => $res): ?>
                                <?php 
                                $avg_score = round($res['avg_saw_score'], 2);
                                $score_pct = min(100, $avg_score); // Score is already out of 100
                                $is_winner = ($rank === 0 && $avg_score > 0);
                                
                                // Dynamic styling for winner vs others
                                $card_border = $is_winner ? 'border-green-200 bg-green-50/50' : 'border-slate-100 bg-white';
                                $bar_gradient = $is_winner 
                                    ? 'from-green-500 to-emerald-400' 
                                    : 'from-blue-500 to-blue-400';
                                $rank_bg = $is_winner ? 'bg-green-500 text-white' : 'bg-slate-200 text-slate-600';
                                ?>
                                
                                <div class="border <?php echo $card_border; ?> rounded-2xl p-6 transition-all hover:shadow-lg">
                                    <!-- Rank + Name + Score -->
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-10 h-10 <?php echo $rank_bg; ?> rounded-xl flex items-center justify-center font-oswald text-lg font-bold shrink-0">
                                            <?php echo $rank + 1; ?>
                                        </div>
                                        
                                        <?php if ($res['foto']): ?>
                                            <div class="w-12 h-12 rounded-xl overflow-hidden border-2 border-white shadow-md shrink-0">
                                                <img src="uploads/<?php echo htmlspecialchars($res['foto']); ?>" alt="Foto" class="w-full h-full object-cover">
                                            </div>
                                        <?php endif; ?>

                                        <div class="flex-grow">
                                            <h4 class="font-oswald text-2xl uppercase tracking-tight text-slate-800 leading-tight">
                                                <?php if($is_winner) echo '👑 '; ?>
                                                <?php echo htmlspecialchars($res['nama_kandidat']); ?>
                                            </h4>
                                            <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest">
                                                <?php echo $res['total_evaluations']; ?> Evaluation<?php echo $res['total_evaluations'] != 1 ? 's' : ''; ?> Received
                                            </p>
                                        </div>

                                        <div class="text-right shrink-0">
                                            <span class="font-oswald text-3xl <?php echo $is_winner ? 'text-green-600' : 'text-blue-600'; ?> tabular-nums"><?php echo number_format($avg_score, 2); ?></span>
                                            <span class="font-mono text-[10px] text-slate-400 ml-1">/ 100</span>
                                        </div>
                                    </div>

                                    <!-- SAW Score Bar -->
                                    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden mb-4">
                                        <div class="h-full bg-gradient-to-r <?php echo $bar_gradient; ?> rounded-full transition-all duration-1000 ease-out" style="width: <?php echo $score_pct; ?>%;"></div>
                                    </div>

                                    <!-- Criteria Breakdown -->
                                    <div class="grid grid-cols-5 gap-2">
                                        <?php
                                        $criteria = [
                                            ['label' => 'C1 · Visi', 'val' => $res['avg_c1'], 'weight' => '30%'],
                                            ['label' => 'C2 · Lead', 'val' => $res['avg_c2'], 'weight' => '25%'],
                                            ['label' => 'C3 · Integ', 'val' => $res['avg_c3'], 'weight' => '20%'],
                                            ['label' => 'C4 · Komm', 'val' => $res['avg_c4'], 'weight' => '15%'],
                                            ['label' => 'C5 · Exp', 'val' => $res['avg_c5'], 'weight' => '10%'],
                                        ];
                                        foreach ($criteria as $c):
                                            $c_pct = ($c['val'] / 5) * 100;
                                        ?>
                                        <div class="bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
                                            <p class="font-mono text-[8px] text-slate-400 uppercase tracking-widest mb-1"><?php echo $c['label']; ?></p>
                                            <p class="font-oswald text-lg text-slate-800"><?php echo number_format($c['val'], 1); ?></p>
                                            <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden mt-1.5">
                                                <div class="h-full bg-blue-400 rounded-full" style="width: <?php echo $c_pct; ?>%"></div>
                                            </div>
                                            <p class="font-mono text-[7px] text-slate-400 mt-1"><?php echo $c['weight']; ?></p>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <?php if ($is_winner): ?>
                                    <div class="mt-4 pt-4 border-t border-green-200 flex items-center gap-2">
                                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                        <p class="font-mono text-[9px] text-green-600 uppercase tracking-widest font-bold">Highest Average SAW Score — Decision Winner</p>
                                    </div>
                                    <?php endif; ?>
                                </div>

                            <?php endforeach; ?>
                        </div>

                        <!-- SAW Formula Reference -->
                        <div class="mt-10 pt-8 border-t border-slate-100">
                            <div class="bg-slate-900 text-white rounded-2xl p-6">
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
                <div class="py-20 text-center border-2 border-dashed border-slate-200 rounded-[3rem]">
                    <p class="font-oswald text-2xl text-slate-400 uppercase tracking-widest">No Completed Missions</p>
                    <p class="font-mono text-[10px] text-slate-400 uppercase tracking-widest mt-2">Check back after the active timers expire.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php require_once 'footer2.php'; ?>