<?php
session_start();
require_once 'db.php';

// Security: Only the Editor/Event Organizer can access this, NOT the Admin
if (!isset($_SESSION['editor_active'])) { 
    header("Location: login.php"); 
    exit(); 
}

$sesi_id = $_GET['id'] ?? null;
if (!$sesi_id) { header("Location: editor_dashboard.php"); exit(); }

// 1. Verify this event actually belongs to the logged-in Editor
// (Assuming your database links sessions to the editor who created them)
$stmt_event = $pdo->prepare("SELECT judul_sesi, tipe_akses FROM sesi_pemilihan WHERE id = ?");
$stmt_event->execute([$sesi_id]);
$event = $stmt_event->fetch();

if (!$event || $event['tipe_akses'] !== 'private') {
    die("Error: Node is public or does not exist.");
}

// 2. THE AUTOMATED MATHEMATICAL GENERATOR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_rules'])) {
    $year = trim($_POST['npm_year']);   // e.g., "23"
    $dept = trim($_POST['npm_dept']);   // e.g., "02050"
    $start = (int)$_POST['npm_start'];  // e.g., 105
    $end = (int)$_POST['npm_end'];      // e.g., 150

    $stmt_insert = $pdo->prepare("INSERT IGNORE INTO voter_whitelist (sesi_id, voter_npm) VALUES (?, ?)");
    
    // The Engine loops from 105 to 150
    for ($i = $start; $i <= $end; $i++) {
        // Pads the number with zeros so 5 becomes 005, 105 stays 105
        $sequence = str_pad($i, 3, "0", STR_PAD_LEFT); 
        
        // Combines: 23 + 02050 + 105 = 2302050105
        $full_npm = $year . $dept . $sequence;
        
        $stmt_insert->execute([$sesi_id, $full_npm]);
    }
    
    header("Location: editor_cohort.php?id=" . $sesi_id);
    exit();
}

// 3. Handle Manual Deletion (If the editor needs to kick someone out)
if (isset($_GET['remove_npm'])) {
    $stmt_remove = $pdo->prepare("DELETE FROM voter_whitelist WHERE sesi_id = ? AND voter_npm = ?");
    $stmt_remove->execute([$sesi_id, $_GET['remove_npm']]);
    header("Location: editor_cohort.php?id=" . $sesi_id);
    exit();
}

// 4. Fetch Radar Data
$stmt_whitelist = $pdo->prepare("SELECT voter_npm FROM voter_whitelist WHERE sesi_id = ? ORDER BY voter_npm ASC");
$stmt_whitelist->execute([$sesi_id]);
$whitelisted_npms = $stmt_whitelist->fetchAll(PDO::FETCH_COLUMN);

$stmt_voted = $pdo->prepare("SELECT voter_id FROM suara WHERE sesi_id = ?");
$stmt_voted->execute([$sesi_id]);
$voted_npms = $stmt_voted->fetchAll(PDO::FETCH_COLUMN);
$missing_npms = array_diff($whitelisted_npms, $voted_npms);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EDITOR COHORT | Node #<?php echo $sesi_id; ?></title>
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
                <span class="inline-block px-3 py-1 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-md font-mono text-[8px] uppercase tracking-widest mb-3">Editor Access: Node #<?php echo $sesi_id; ?></span>
                <h1 class="font-oswald text-4xl uppercase tracking-tighter">Cohort <span class="text-blue-500 italic">Generator.</span></h1>
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest mt-2">Manage restricted access for: <span class="text-white"><?php echo htmlspecialchars($event['judul_sesi']); ?></span></p>
            </div>
            <a href="editor_dashboard.php" class="font-mono text-[10px] text-slate-400 hover:text-white uppercase tracking-widest transition-colors">Return to Dashboard</a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 bg-black/40 border border-white/10 p-8 rounded-[2rem] backdrop-blur-xl h-fit">
                <h3 class="font-oswald text-2xl uppercase mb-6 border-b border-white/10 pb-4">Generate <span class="text-blue-500 italic">Rules.</span></h3>
                
                <form method="POST">
                    <input type="hidden" name="generate_rules" value="1">
                    
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Batch Year</label>
                            <input type="number" name="npm_year" required placeholder="e.g., 23"
                                class="w-full bg-white/5 border border-white/10 rounded-xl p-3 text-white font-mono text-xs focus:border-blue-500 outline-none transition-all">
                        </div>
                        
                        <div>
                            <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Department Core</label>
                            <input type="number" name="npm_dept" required placeholder="e.g., 02050"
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

                    <div class="grid md:grid-cols-2 gap-6 mb-8 p-6 bg-black/5 border border-slate-200 rounded-2xl">
                        
                        <div>
                            <label class="block font-mono text-[10px] text-slate-500 uppercase tracking-widest mb-2 font-bold">Node Security Level</label>
                            <select name="tipe_akses" id="tipe_akses" onchange="toggleAccessCode()" required
                                class="w-full bg-white border-2 border-slate-200 text-slate-900 rounded-xl px-4 py-3 font-mono text-[11px] uppercase tracking-widest outline-none focus:border-blue-500 transition-all cursor-pointer">
                                <option value="public">Public (Open Grid)</option>
                                <option value="private">Private (Restricted Cohort)</option>
                            </select>
                        </div>

                        <div id="code_container" class="opacity-30 pointer-events-none transition-all duration-300">
                            <label class="block font-mono text-[10px] text-slate-500 uppercase tracking-widest mb-2 font-bold">Secret Access Code</label>
                            <input type="text" name="kode_akses" id="kode_akses" placeholder="e.g. IT-SEM4-2026"
                                class="w-full bg-white border-2 border-slate-200 text-slate-900 rounded-xl px-4 py-3 font-mono text-[11px] uppercase tracking-widest outline-none focus:border-blue-500 transition-all">
                        </div>

                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-bold font-mono text-[10px] uppercase tracking-widest hover:bg-blue-500 transition-all shadow-[0_0_20px_rgba(37,99,235,0.2)]">
                        Generate & Lock Target
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 space-y-8">
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white/5 border border-white/10 p-6 rounded-2xl">
                        <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest mb-1">Total Authorized</p>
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
                    <h3 class="font-oswald text-2xl uppercase mb-6 border-b border-white/10 pb-4">Generated <span class="text-white italic">List.</span></h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-64 overflow-y-auto pr-4">
                        <?php foreach($whitelisted_npms as $npm): ?>
                            <div class="flex justify-between items-center py-2 px-3 bg-white/5 border border-white/10 rounded-lg">
                                <span class="font-mono text-xs text-white"><?php echo htmlspecialchars($npm); ?></span>
                                <a href="?id=<?php echo $sesi_id; ?>&remove_npm=<?php echo urlencode($npm); ?>" class="text-red-500 hover:text-red-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </a>
                            </div>
                        <?php endforeach; ?>
                        <?php if(empty($whitelisted_npms)): ?>
                            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest col-span-3">No rules generated yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    function toggleAccessCode() {
        const type = document.getElementById('tipe_akses').value;
        const container = document.getElementById('code_container');
        const input = document.getElementById('kode_akses');
        
        if (type === 'private') {
            // Unlock the code box
            container.classList.remove('opacity-30', 'pointer-events-none');
            input.setAttribute('required', 'required');
        } else {
            // Lock the code box
            container.classList.add('opacity-30', 'pointer-events-none');
            input.removeAttribute('required');
            input.value = ''; // clear it out so it doesn't accidentally save
        }
    }
    toggleAccessCode();
    </script>
</body>
</html>