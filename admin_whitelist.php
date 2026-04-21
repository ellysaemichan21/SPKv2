<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin_active'])) { header("Location: admin_login.php"); exit(); }

$sesi_id = $_GET['id'] ?? null;
if (!$sesi_id) { header("Location: admin_dashboard.php"); exit(); }

// 1. Get Event Details
$stmt_event = $pdo->prepare("SELECT judul_sesi, tipe_akses FROM sesi_pemilihan WHERE id = ?");
$stmt_event->execute([$sesi_id]);
$event = $stmt_event->fetch();

if (!$event || $event['tipe_akses'] !== 'private') {
    die("Error: Whitelists can only be applied to Private Nodes.");
}

// 2. Handle Add to Whitelist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_rules'])) {
    $year = trim((string)($_POST['npm_year'] ?? ''));
    $dept = trim((string)($_POST['npm_dept'] ?? ''));
    $start = (int)($_POST['npm_start'] ?? 0);
    $end = (int)($_POST['npm_end'] ?? 0);

    if ($year !== '' && $dept !== '' && $start > 0 && $end >= $start) {
        $year = str_pad(preg_replace('/\D/', '', $year), 2, '0', STR_PAD_LEFT);
        $dept = str_pad(preg_replace('/\D/', '', $dept), 5, '0', STR_PAD_LEFT);

        $stmt_insert = $pdo->prepare("INSERT IGNORE INTO voter_whitelist (sesi_id, voter_npm) VALUES (?, ?)");
        for ($i = $start; $i <= $end; $i++) {
            $serial = str_pad((string)$i, 3, '0', STR_PAD_LEFT);
            $generated_npm = $year . $dept . $serial;
            $stmt_insert->execute([$sesi_id, $generated_npm]);
        }
    }

    // Refresh to show updated lists
    header("Location: admin_whitelist.php?id=" . $sesi_id);
    exit();
}

// 3. Handle Remove from Whitelist
if (isset($_GET['remove_npm'])) {
    $stmt_remove = $pdo->prepare("DELETE FROM voter_whitelist WHERE sesi_id = ? AND voter_npm = ?");
    $stmt_remove->execute([$sesi_id, $_GET['remove_npm']]);
    header("Location: admin_whitelist.php?id=" . $sesi_id);
    exit();
}

// 4. Fetch the Data for the Radar
$stmt_whitelist = $pdo->prepare("SELECT voter_npm FROM voter_whitelist WHERE sesi_id = ?");
$stmt_whitelist->execute([$sesi_id]);
$whitelisted_npms = $stmt_whitelist->fetchAll(PDO::FETCH_COLUMN);

$stmt_voted = $pdo->prepare("SELECT voter_id FROM suara WHERE sesi_id = ?");
$stmt_voted->execute([$sesi_id]);
$voted_npms = $stmt_voted->fetchAll(PDO::FETCH_COLUMN);

// Calculate who is slacking (Missing Nodes)
$missing_npms = array_diff($whitelisted_npms, $voted_npms);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>COHORT CONTROL | Node #<?php echo $sesi_id; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505; color: #fff; font-family: 'Inter', sans-serif; }
        .bg-grid { background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="bg-grid min-h-screen p-12">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-end mb-12">
            <div>
                <span class="inline-block px-3 py-1 bg-orange-500/10 text-orange-500 border border-orange-500/20 rounded-md font-mono text-[8px] uppercase tracking-widest mb-3">Target Node: #<?php echo $sesi_id; ?></span>
                <h1 class="font-oswald text-4xl uppercase tracking-tighter">Cohort <span class="text-blue-500 italic">Control.</span></h1>
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest mt-2">Manage restricted access for: <span class="text-white"><?php echo htmlspecialchars($event['judul_sesi']); ?></span></p>
            </div>
            <a href="admin_dashboard.php" class="font-mono text-[10px] text-slate-400 hover:text-white uppercase tracking-widest transition-colors">Return to Dashboard</a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 bg-black/40 border border-white/10 p-8 rounded-[2rem] backdrop-blur-xl h-fit">
                <h3 class="font-oswald text-2xl uppercase mb-6 border-b border-white/10 pb-4">Generate <span class="text-blue-500 italic">Identities.</span></h3>
                
                <form method="POST">
                    <input type="hidden" name="generate_rules" value="1">
                    
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Batch Year (e.g., 23)</label>
                            <input type="number" name="npm_year" required placeholder="23"
                                class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white font-mono text-xs focus:border-blue-500 outline-none transition-all">
                        </div>
                        
                        <div>
                            <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Department Code (e.g., 02050)</label>
                            <input type="number" name="npm_dept" required placeholder="02050"
                                class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white font-mono text-xs focus:border-blue-500 outline-none transition-all">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Start No.</label>
                                <input type="number" name="npm_start" required placeholder="105"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white font-mono text-xs focus:border-blue-500 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">End No.</label>
                                <input type="number" name="npm_end" required placeholder="150"
                                    class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white font-mono text-xs focus:border-blue-500 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold font-mono text-[10px] uppercase tracking-widest hover:bg-blue-500 transition-all shadow-[0_0_20px_rgba(37,99,235,0.2)]">
                        Generate & Lock Cohort
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 space-y-8">
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                        <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest mb-1">Total Whitelisted</p>
                        <p class="font-oswald text-3xl"><?php echo count($whitelisted_npms); ?></p>
                    </div>
                    <div class="bg-green-500/10 border border-green-500/30 p-6 rounded-2xl">
                        <p class="font-mono text-[9px] text-green-500 uppercase tracking-widest mb-1">Votes Cast</p>
                        <p class="font-oswald text-3xl text-green-500"><?php echo count(array_intersect($whitelisted_npms, $voted_npms)); ?></p>
                    </div>
                    <div class="bg-red-500/10 border border-red-500/30 p-6 rounded-2xl">
                        <p class="font-mono text-[9px] text-red-500 uppercase tracking-widest mb-1">Missing Nodes</p>
                        <p class="font-oswald text-3xl text-red-500"><?php echo count($missing_npms); ?></p>
                    </div>
                </div>

                <div class="bg-black/40 border border-white/10 rounded-[2rem] p-8 backdrop-blur-xl">
                    <div class="flex justify-between items-end mb-6 border-b border-white/10 pb-4">
                        <h3 class="font-oswald text-2xl uppercase">Unresponsive <span class="text-red-500 italic">Nodes.</span></h3>
                        
                        <?php if(count($missing_npms) > 0): ?>
                            <button onclick="navigator.clipboard.writeText('<?php echo implode(', ', $missing_npms); ?>'); alert('NPMs copied to clipboard!');" 
                                    class="text-[9px] font-bold font-mono text-slate-400 hover:text-white uppercase tracking-widest transition-colors">
                                Copy List
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <?php if (count($missing_npms) > 0): ?>
                            <?php foreach($missing_npms as $npm): ?>
                                <span class="px-3 py-1 bg-red-500/10 border border-red-500/30 text-red-400 font-mono text-xs rounded-md">
                                    <?php echo htmlspecialchars($npm); ?>
                                </span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest">All whitelisted nodes have successfully transmitted their votes.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <details class="group bg-white/5 border border-white/10 rounded-2xl">
                    <summary class="p-6 font-mono text-[10px] uppercase tracking-widest text-slate-400 cursor-pointer outline-none group-open:border-b border-white/10">View Full Allowed Cohort</summary>
                    <div class="p-6 max-h-64 overflow-y-auto">
                        <?php foreach($whitelisted_npms as $npm): ?>
                            <div class="flex justify-between items-center py-2 border-b border-white/5 last:border-0">
                                <span class="font-mono text-xs text-white"><?php echo htmlspecialchars($npm); ?></span>
                                <a href="?id=<?php echo $sesi_id; ?>&remove_npm=<?php echo urlencode($npm); ?>" onclick="return confirm('Remove NPM from Whitelist?')" class="text-red-500 text-[10px] uppercase font-bold hover:underline">Revoke</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </details>

            </div>
        </div>
    </div>
</body>
</html>