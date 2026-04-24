<?php
// profile.php — Voter personal dashboard
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
require_once 'db.php';
require_once 'header2.php';

$voter_npm = $_SESSION['voter_npm'] ?? '';

// Fetch voter basic info
try {
    $stmt = $pdo->prepare("SELECT npm, email FROM pengguna WHERE npm = ?");
    $stmt->execute([$voter_npm]);
    $voter = $stmt->fetch();
} catch (Exception $e) {
    $voter = ['npm' => $voter_npm, 'email' => '—'];
}

// Voting history — sessions the user participated in
try {
    $stmt = $pdo->prepare("
        SELECT 
            s.id as sesi_id,
            s.judul_sesi,
            s.status as sesi_status,
            s.waktu_selesai,
            COUNT(DISTINCT ss.kandidat_id) as candidates_evaluated,
            MAX(ss.final_saw_score) as best_score,
            MIN(ss.created_at) as voted_at
        FROM suara_saw ss
        JOIN sesi_pemilihan s ON ss.sesi_id = s.id
        WHERE ss.voter_npm = ?
        GROUP BY ss.sesi_id, s.id, s.judul_sesi, s.status, s.waktu_selesai
        ORDER BY voted_at DESC
    ");
    $stmt->execute([$voter_npm]);
    $history = $stmt->fetchAll();
} catch (Exception $e) {
    $history = [];
}

// Platform totals for this user
$total_participated = count($history);
$total_evaluations  = 0;
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM suara_saw WHERE voter_npm = ?");
    $stmt->execute([$voter_npm]);
    $total_evaluations = (int)$stmt->fetchColumn();
} catch (Exception $e) {}

$is_id = current_lang() === 'id';
?>

<main class="min-h-screen dark:bg-slate-950 pb-32 transition-colors duration-500">

    <!-- Profile Hero -->
    <section class="relative pt-16 pb-16 px-8 border-b border-slate-200 dark:border-white/10 overflow-hidden transition-colors duration-500">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-[400px] bg-blue-50/60 dark:bg-blue-900/10 rounded-full blur-[100px] -z-10"></div>

        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-8 reveal-pop">
                <!-- Avatar -->
                <div class="relative shrink-0">
                    <div class="w-28 h-28 rounded-[2rem] bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-2xl shadow-blue-500/30">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <span class="absolute -bottom-2 -right-2 w-6 h-6 bg-green-500 rounded-full border-2 border-white dark:border-slate-950 shadow animate-pulse"></span>
                </div>

                <!-- Info -->
                <div class="text-center md:text-left flex-grow">
                    <p class="font-mono text-[9px] text-blue-500 dark:text-blue-400 uppercase tracking-[0.4em] mb-2"><?php echo $is_id ? 'Identitas Terverifikasi' : 'Verified Identity'; ?></p>
                    <h1 class="font-oswald text-5xl md:text-6xl uppercase tracking-tighter text-slate-900 dark:text-white mb-1 transition-colors duration-500">
                        NPM <span class="text-blue-600 dark:text-blue-400"><?php echo htmlspecialchars($voter_npm); ?></span>
                    </h1>
                    <p class="font-mono text-sm text-slate-500 dark:text-slate-400 mb-6"><?php echo htmlspecialchars($voter['email'] ?? '—'); ?></p>

                    <!-- Mini Stats -->
                    <div class="flex flex-wrap justify-center md:justify-start gap-4">
                        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-3 text-center transition-colors duration-500">
                            <p class="font-oswald text-3xl text-blue-600 dark:text-blue-400"><?php echo $total_participated; ?></p>
                            <p class="font-mono text-[8px] text-slate-400 uppercase tracking-widest"><?php echo $is_id ? 'Sesi Diikuti' : 'Sessions Joined'; ?></p>
                        </div>
                        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-3 text-center transition-colors duration-500">
                            <p class="font-oswald text-3xl text-green-600 dark:text-green-400"><?php echo $total_evaluations; ?></p>
                            <p class="font-mono text-[8px] text-slate-400 uppercase tracking-widest"><?php echo $is_id ? 'Total Evaluasi' : 'Total Evaluations'; ?></p>
                        </div>
                        <div class="bg-white dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-3 text-center transition-colors duration-500">
                            <p class="font-oswald text-3xl text-violet-600 dark:text-violet-400">SAW</p>
                            <p class="font-mono text-[8px] text-slate-400 uppercase tracking-widest"><?php echo $is_id ? 'Metode Digunakan' : 'Method Used'; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Logout -->
                <div class="shrink-0">
                    <a href="logout.php" class="inline-flex items-center gap-2 px-5 py-3 border border-red-200 dark:border-red-500/30 text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-bold text-[10px] uppercase tracking-widest rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <?php echo $is_id ? 'Keluar' : 'Logout'; ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Voting History -->
    <section class="max-w-5xl mx-auto px-8 pt-16">
        <div class="flex items-center gap-6 mb-10 reveal-pop">
            <h2 class="font-oswald text-4xl uppercase tracking-tighter text-slate-900 dark:text-white whitespace-nowrap transition-colors duration-500">
                <?php echo $is_id ? 'Riwayat Partisipasi' : 'Participation History'; ?>
            </h2>
            <div class="flex-grow h-px bg-slate-200 dark:bg-white/10"></div>
        </div>

        <?php if (!empty($history)): ?>
        <div class="space-y-5">
            <?php foreach ($history as $h):
                $status_badge = match($h['sesi_status']) {
                    'active'    => ['bg' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 border-green-200 dark:border-green-500/30', 'dot' => 'bg-green-500', 'label' => $is_id ? 'Aktif' : 'Active'],
                    'completed' => ['bg' => 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-slate-200 dark:border-white/10',        'dot' => 'bg-slate-400',  'label' => $is_id ? 'Selesai' : 'Completed'],
                    default     => ['bg' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 border-orange-200 dark:border-orange-500/30','dot' => 'bg-orange-500', 'label' => $is_id ? 'Tertunda' : 'Pending'],
                };
            ?>
            <div class="group bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 rounded-[2rem] p-6 flex flex-col md:flex-row items-start md:items-center gap-4 hover:border-blue-300 dark:hover:border-blue-500/40 hover:shadow-xl transition-all duration-300 reveal-below">

                <!-- Icon -->
                <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 rounded-2xl flex items-center justify-center shrink-0 border border-blue-100 dark:border-blue-500/20">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>

                <!-- Info -->
                <div class="flex-grow min-w-0">
                    <div class="flex items-center gap-3 mb-1 flex-wrap">
                        <h3 class="font-oswald text-2xl uppercase tracking-tight text-slate-800 dark:text-white transition-colors duration-500 truncate">
                            <?php echo htmlspecialchars($h['judul_sesi']); ?>
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 <?php echo $status_badge['bg']; ?> border rounded-md font-mono text-[7px] uppercase tracking-widest">
                            <span class="w-1.5 h-1.5 <?php echo $status_badge['dot']; ?> rounded-full"></span>
                            <?php echo $status_badge['label']; ?>
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-4 text-[9px] font-mono text-slate-400 uppercase tracking-widest">
                        <span><?php echo $is_id ? 'Kandidat Dievaluasi: ' : 'Candidates Evaluated: '; ?><strong class="text-slate-700 dark:text-slate-300"><?php echo $h['candidates_evaluated']; ?></strong></span>
                        <span><?php echo $is_id ? 'Skor Tertinggi: ' : 'Best Score: '; ?><strong class="text-blue-600 dark:text-blue-400"><?php echo number_format((float)$h['best_score'], 2); ?></strong></span>
                        <span><?php echo $is_id ? 'Tanggal: ' : 'Date: '; ?><strong class="text-slate-700 dark:text-slate-300"><?php echo date('d M Y H:i', strtotime($h['voted_at'])); ?></strong></span>
                    </div>
                </div>

                <!-- Link -->
                <?php if ($h['sesi_status'] === 'completed'): ?>
                <a href="results.php" class="shrink-0 px-5 py-3 bg-slate-900 dark:bg-blue-600 text-white text-[9px] font-bold uppercase tracking-widest rounded-xl hover:bg-blue-600 dark:hover:bg-blue-500 transition-all">
                    <?php echo $is_id ? 'Lihat Hasil' : 'View Results'; ?>
                </a>
                <?php elseif ($h['sesi_status'] === 'active'): ?>
                <a href="ballot.php" class="shrink-0 px-5 py-3 bg-green-600 text-white text-[9px] font-bold uppercase tracking-widest rounded-xl hover:bg-green-500 transition-all">
                    <?php echo $is_id ? 'Sesi Aktif' : 'Active Session'; ?>
                </a>
                <?php endif; ?>

            </div>
            <?php endforeach; ?>
        </div>

        <?php else: ?>
        <div class="py-20 text-center border-2 border-dashed border-slate-200 dark:border-white/10 rounded-[2.5rem] transition-colors duration-500">
            <div class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <p class="font-oswald text-2xl text-slate-400 dark:text-slate-500 uppercase tracking-widest">
                <?php echo $is_id ? 'Belum Ada Riwayat' : 'No History Yet'; ?>
            </p>
            <p class="font-mono text-[10px] text-slate-400 dark:text-slate-600 uppercase tracking-widest mt-2">
                <?php echo $is_id ? 'Ikuti sesi pemilihan untuk melihat riwayat di sini.' : 'Participate in an election session to see your history here.'; ?>
            </p>
            <a href="ballot.php" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-blue-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-xl hover:bg-blue-500 transition-all">
                <?php echo $is_id ? 'Ke Bilik Suara' : 'Go to Ballot'; ?>
            </a>
        </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once 'footer2.php'; ?>
