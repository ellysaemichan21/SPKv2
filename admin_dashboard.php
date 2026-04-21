<?php
session_start();
if (!isset($_SESSION['admin_active']) || $_SESSION['admin_active'] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once 'db.php'; 

// RADAR 1: Fetch PENDING events
try {
    $stmt1 = $pdo->prepare("SELECT * FROM sesi_pemilihan WHERE status = 'pending' ORDER BY created_at DESC");
    $stmt1->execute();
    $pending_requests = $stmt1->fetchAll();
} catch (PDOException $e) { $pending_requests = []; }

// RADAR 2: Fetch ACTIVE events + LIVE TELEMETRY (Vote Count & Last Vote Time)
try {
    $stmt2 = $pdo->prepare("
        SELECT sp.*, 
               (SELECT COUNT(id) FROM suara WHERE sesi_id = sp.id) as total_votes,
               (SELECT MAX(waktu_voting) FROM suara WHERE sesi_id = sp.id) as last_vote_time
        FROM sesi_pemilihan sp 
        WHERE sp.status = 'active' 
        ORDER BY sp.waktu_mulai ASC
    ");
    $stmt2->execute();
    $active_sessions = $stmt2->fetchAll();
} catch (PDOException $e) { $active_sessions = []; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Mission Control</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #050505; color: #ffffff; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .font-mono { font-family: 'Space Mono', monospace; }
        .bg-grid { background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 30px 30px; }
    </style>
</head>
<body class="antialiased bg-grid min-h-screen pb-32">

    <nav class="border-b border-white/10 bg-black/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                <h1 class="font-oswald text-2xl uppercase tracking-widest">VOTE.HUB <span class="text-blue-500 italic">Command.</span></h1>
            </div>
            <div class="flex items-center gap-8">
                <a href="export_csv.php" class="hidden md:flex items-center gap-2 px-6 py-2 bg-green-600/20 border border-green-500/50 text-green-400 hover:bg-green-600 hover:text-white rounded-full font-bold text-[9px] uppercase tracking-widest transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Download Global Archive
                </a>

                <div class="text-right hidden md:block">
                    <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest">Active Commander</p>
                    <p class="font-bold text-[11px] uppercase tracking-widest"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <a href="admin_logout.php" class="font-mono text-[10px] text-red-500 hover:text-red-400 uppercase tracking-[0.2em] transition-colors">
                    Terminate Session
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 pt-12">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
            <div class="bg-white/5 border border-white/10 p-6 rounded-3xl backdrop-blur-sm">
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-widest mb-2">Network Status</p>
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <p class="font-oswald text-3xl uppercase">Optimized</p>
                </div>
            </div>
            <div class="bg-blue-600 border border-blue-500 p-6 rounded-3xl shadow-[0_0_30px_rgba(37,99,235,0.2)]">
                <p class="font-mono text-[10px] text-blue-200 uppercase tracking-widest mb-2">Active Missions</p>
                <p class="font-oswald text-3xl uppercase text-white"><?php echo count($active_sessions); ?> Nodes</p>
            </div>
            <div class="bg-yellow-500/10 border border-yellow-500/30 p-6 rounded-3xl">
                <p class="font-mono text-[10px] text-yellow-500 uppercase tracking-widest mb-2">Pending Events</p>
                <p class="font-oswald text-3xl uppercase text-yellow-500"><?php echo count($pending_requests); ?> Dossiers</p>
            </div>
        </div>

        <div class="mb-8 border-b border-white/10 pb-4 mt-20 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="font-oswald text-4xl uppercase tracking-tighter text-green-500 italic">Historical <span class="text-white">Audit.</span></h2>
                <p class="font-mono text-[10px] text-slate-500 uppercase tracking-[0.3em] mt-2">Verify data integrity before public reveal</p>
            </div>
            <a href="export_csv.php?clear_audit=1"
               onclick="return confirm('DOWNLOAD GLOBAL ARCHIVE and then CLEAR all completed historical audit data? This action is irreversible.');"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-red-500/40 bg-red-500/10 text-red-300 hover:bg-red-500 hover:text-white transition-all font-mono text-[9px] uppercase tracking-widest">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Clear Historical Audit
            </a>
        </div>

<div class="grid md:grid-cols-2 gap-6">
    <?php
    // Fetch completed sessions that haven't been exported/deleted yet
    $stmt3 = $pdo->prepare("SELECT * FROM sesi_pemilihan WHERE status = 'completed' ORDER BY waktu_selesai DESC");
    $stmt3->execute();
    $completed = $stmt3->fetchAll();

    foreach ($completed as $c):
    ?>
    <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 flex flex-col relative overflow-hidden">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h3 class="font-oswald text-2xl uppercase tracking-wider text-white"><?php echo htmlspecialchars($c['judul_sesi']); ?></h3>
                <p class="font-mono text-[9px] text-slate-500 uppercase tracking-widest mt-1">Concluded: <?php echo $c['waktu_selesai']; ?></p>
            </div>
            <div class="text-right">
                <span class="inline-block px-2 py-1 <?php echo ($c['show_result'] == 'show') ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400'; ?> border border-white/5 rounded font-mono text-[8px] uppercase tracking-widest">
                    Public Visibility: <?php echo $c['show_result']; ?>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 mt-auto">
            <a href="admin_purge_votes.php?id=<?php echo $c['id']; ?>" class="py-3 bg-white/5 border border-white/10 text-center rounded-xl font-mono text-[9px] uppercase tracking-widest hover:bg-white/10 transition-all">
                Audit/Purge Votes
            </a>
            
            <?php if($c['show_result'] == 'hidden'): ?>
                <a href="action_manage_results.php?id=<?php echo $c['id']; ?>&mode=force" class="py-3 bg-green-600 text-white text-center rounded-xl font-mono text-[9px] font-bold uppercase tracking-widest hover:bg-green-500 transition-all shadow-[0_0_20px_rgba(34,197,94,0.2)]">
                    Force Show Results
                </a>
            <?php else: ?>
                <button disabled class="py-3 bg-slate-800 text-slate-500 text-center rounded-xl font-mono text-[9px] uppercase tracking-widest">
                    Published
                </button>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

        <div class="mb-8 border-b border-white/10 pb-4">
            <h2 class="font-oswald text-4xl uppercase tracking-tighter">Event <span class="text-yellow-500 italic">Queue.</span></h2>
            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-[0.3em] mt-2">Awaiting Authorization</p>
        </div>

        <div class="bg-black/40 border border-white/10 rounded-[2.5rem] p-2 overflow-hidden shadow-2xl backdrop-blur-xl mb-16">
            <?php if (count($pending_requests) > 0): ?>
                <div class="divide-y divide-white/5">
                    <?php foreach ($pending_requests as $req): ?>
                        <div class="p-8 flex flex-col lg:flex-row items-center gap-8 hover:bg-white/[0.02] transition-colors rounded-3xl">
                            <div class="flex-grow text-center lg:text-left">
                                <span class="inline-block px-3 py-1 bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 rounded-md font-mono text-[8px] uppercase tracking-widest mb-3">Pending Activation</span>
                                <h3 class="font-oswald text-2xl uppercase tracking-wider mb-1"><?php echo htmlspecialchars($req['judul_sesi']); ?></h3>
                                <p class="font-mono text-[10px] text-blue-400 uppercase tracking-widest">ACCESS: <?php echo htmlspecialchars($req['tipe_akses']); ?></p>
                            </div>
                            <div class="flex items-center gap-4 shrink-0">
                                <a href="admin_edit_session.php?id=<?php echo $req['id']; ?>" class="px-6 py-3 rounded-xl bg-slate-800 text-white font-bold text-[10px] uppercase tracking-widest hover:bg-slate-700 transition-all">
                                    Edit Data
                                </a>
                                
                                <a href="action_approve.php?id=<?php echo $req['id']; ?>" onclick="return confirm('AUTHORIZE EVENT?')" class="px-6 py-3 rounded-xl bg-blue-600 text-white font-bold text-[10px] uppercase tracking-widest hover:bg-blue-500 transition-all shadow-[0_0_20px_rgba(37,99,235,0.3)]">
                                    Approve
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-10 text-center text-slate-500 font-mono text-[10px] uppercase tracking-widest">Queue Empty</div>
            <?php endif; ?>
        </div>

        <div class="mb-8 border-b border-white/10 pb-4">
            <h2 class="font-oswald text-4xl uppercase tracking-tighter">Active <span class="text-blue-500 italic">Missions.</span></h2>
            <p class="font-mono text-[10px] text-slate-500 uppercase tracking-[0.3em] mt-2">Manage running or scheduled events</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <?php if (count($active_sessions) > 0): ?>
                <?php foreach ($active_sessions as $sesi): ?>
                    
                    <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 hover:border-blue-500/50 transition-all flex flex-col relative overflow-hidden group">
                        
                        <?php 
                        $now = new DateTime();
                        $start = new DateTime($sesi['waktu_mulai']);
                        $end = new DateTime($sesi['waktu_selesai']);
                        
                        $is_waiting = false;
                        if ($now < $start) {
                            $time_status = "<span class='text-yellow-500'>Scheduled (Waiting)</span>";
                            $is_waiting = true;
                        } elseif ($now >= $start && $now <= $end) {
                            $time_status = "<span class='text-green-500 animate-pulse'>Live & Broadcasting</span>";
                        } else {
                            $time_status = "<span class='text-red-500'>Time Expired</span>";
                        }
                        ?>

                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <span class="inline-block px-3 py-1 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-md font-mono text-[8px] uppercase tracking-widest mb-3">ID: #<?php echo $sesi['id']; ?></span>
                                <h3 class="font-oswald text-2xl uppercase tracking-wider text-white mb-2"><?php echo htmlspecialchars($sesi['judul_sesi']); ?></h3>
                                <p class="font-mono text-[10px] uppercase tracking-widest font-bold">STATUS: <?php echo $time_status; ?></p>
                            </div>
                            
                            <?php if($is_waiting): ?>
                                <a href="action_force_start.php?id=<?php echo $sesi['id']; ?>" onclick="return confirm('FORCE START? This will instantly bypass the timer and push the event live to the public.')" class="px-3 py-2 bg-yellow-500 text-black rounded-lg font-bold text-[9px] uppercase tracking-widest hover:bg-yellow-400 transition-all shrink-0">
                                    Force Start
                                </a>
                            <?php endif; ?>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="p-4 bg-black/40 rounded-xl border border-white/5">
                                <p class="font-mono text-[8px] text-slate-500 uppercase tracking-widest mb-1">Total Votes Cast</p>
                                <p class="font-oswald text-2xl text-blue-400"><?php echo number_format($sesi['total_votes']); ?></p>
                            </div>
                            <div class="p-4 bg-black/40 rounded-xl border border-white/5">
                                <p class="font-mono text-[8px] text-slate-500 uppercase tracking-widest mb-1">Last Node Activity</p>
                                <p class="font-mono text-[10px] text-white break-words mt-2">
                                    <?php echo $sesi['last_vote_time'] ? date('d M H:i:s', strtotime($sesi['last_vote_time'])) : 'No Data'; ?>
                                </p>
                            </div>
                        </div>

                        <div class="mb-6 p-4 bg-white/5 rounded-xl border border-white/5">
                            <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest">Start: <span class="text-white"><?php echo $sesi['waktu_mulai']; ?></span></p>
                            <p class="font-mono text-[9px] text-slate-400 uppercase tracking-widest mt-1">End: <span class="text-white"><?php echo $sesi['waktu_selesai']; ?></span></p>
                        </div>

                        <div class="flex items-center gap-2 pt-6 border-t border-white/10 mt-auto">
                            <a href="admin_edit_session.php?id=<?php echo $sesi['id']; ?>" class="flex-1 py-3 text-center rounded-xl bg-blue-600/20 border border-blue-500/30 text-blue-400 font-bold text-[9px] uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all">Edit</a>
                            <a href="action_terminate.php?id=<?php echo $sesi['id']; ?>" onclick="return confirm('FORCE CLOSE EVENT? This stops voting immediately.')" class="flex-1 py-3 text-center rounded-xl border border-orange-500/30 text-orange-400 font-bold text-[9px] uppercase tracking-widest hover:bg-orange-500/10 transition-all">Close</a>
                            
                            <a href="action_delete.php?id=<?php echo $sesi['id']; ?>" onclick="return confirm('NUCLEAR PURGE? This deletes the event AND all candidates permanently.')" class="flex-1 py-3 text-center rounded-xl bg-red-600/20 border border-red-500/30 text-red-400 font-bold text-[9px] uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all">Delete</a>
                        </div>

                        <?php if ($sesi['tipe_akses'] === 'private'): ?>
                            <a href="admin_whitelist.php?id=<?php echo $sesi['id']; ?>" class="mt-2 py-3 text-center rounded-xl border border-orange-500/30 text-orange-400 font-bold text-[9px] uppercase tracking-widest hover:bg-orange-500/10 transition-all">
                                Cohort List
                            </a>
                        <?php endif; ?>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full p-10 text-center text-slate-500 font-mono text-[10px] uppercase tracking-widest border border-dashed border-white/10 rounded-[2rem]">No Active Missions</div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>