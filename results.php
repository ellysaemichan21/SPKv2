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
                <h1 class="font-oswald text-2xl uppercase tracking-widest text-slate-800">Verified <span class="text-green-600 italic">Results.</span></h1>
            </div>
            <a href="ballot.php" class="font-mono text-[10px] text-slate-500 hover:text-blue-600 uppercase tracking-widest font-bold transition-colors">
                Return to Active Ballot
            </a>
        </div>
    </nav>

    <section class="max-w-5xl mx-auto px-6 pt-20">
        <div class="text-center mb-16 reveal-pop">
            <h1 class="text-slate-900 font-oswald text-5xl md:text-7xl uppercase tracking-tighter leading-[0.9] mb-4">
                Official <span class="text-green-600 italic">Outcomes.</span>
            </h1>
            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-[0.3em] font-bold">
                Cryptographically secured final tallies for completed missions.
            </p>
        </div>

        <div class="space-y-12">
            <?php if (count($completed_sessions) > 0): ?>
                <?php foreach ($completed_sessions as $sesi): ?>
                    
                    <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 md:p-12 shadow-xl reveal-below">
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
                        // Fetch candidates and their total votes for this specific session
                        $stmt_kan = $pdo->prepare("
                            SELECT k.nama_kandidat, 
                                   (SELECT COUNT(id) FROM suara WHERE kandidat_id = k.id) as vote_count 
                            FROM kandidat k 
                            WHERE k.sesi_id = ? 
                            ORDER BY vote_count DESC
                        ");
                        $stmt_kan->execute([$sesi['id']]);
                        $results = $stmt_kan->fetchAll();

                        // Calculate total votes across all candidates to find percentages
                        $total_event_votes = 0;
                        foreach ($results as $res) { $total_event_votes += $res['vote_count']; }
                        ?>

                        <div class="space-y-8">
                            <?php foreach ($results as $index => $res): ?>
                                <?php 
                                $percentage = ($total_event_votes > 0) ? round(($res['vote_count'] / $total_event_votes) * 100, 1) : 0; 
                                // Make the winner (index 0) green, others blue
                                $bar_color = ($index === 0 && $res['vote_count'] > 0) ? 'bg-green-500' : 'bg-blue-500';
                                ?>
                                <div>
                                    <div class="flex justify-between items-end mb-2">
                                        <h4 class="font-oswald text-2xl uppercase tracking-tight text-slate-800">
                                            <?php if($index===0 && $res['vote_count'] > 0) echo '👑 '; ?> 
                                            <?php echo htmlspecialchars($res['nama_kandidat']); ?>
                                        </h4>
                                        <div class="text-right">
                                            <span class="font-bold text-lg text-slate-900"><?php echo $res['vote_count']; ?></span>
                                            <span class="font-mono text-[10px] text-slate-500 uppercase tracking-widest">Votes (<?php echo $percentage; ?>%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full h-4 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full <?php echo $bar_color; ?> rounded-full transition-all duration-1000 ease-out" style="width: <?php echo $percentage; ?>%;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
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