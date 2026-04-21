<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin_active'])) exit();

$sesi_id = $_GET['id'] ?? null;

// Handle Delete Action
if (isset($_POST['delete_vote_id'])) {
    $stmt = $pdo->prepare("DELETE FROM suara WHERE id = ?");
    $stmt->execute([$_POST['delete_vote_id']]);
}

$stmt = $pdo->prepare("SELECT s.*, k.nama_kandidat FROM suara s JOIN kandidat k ON s.kandidat_id = k.id WHERE s.sesi_id = ?");
$stmt->execute([$sesi_id]);
$votes = $stmt->fetchAll();
?>
<main class="p-8 bg-grid min-h-screen text-white">
    <h2 class="font-oswald text-3xl uppercase mb-8">Vote Audit: Session #<?php echo $sesi_id; ?></h2>
    
    <div class="bg-black/40 border border-white/10 rounded-2xl overflow-hidden">
        <table class="w-full text-left">
            <tr class="bg-white/5 border-b border-white/10 font-mono text-[10px] text-slate-500 uppercase">
                <th class="p-4">Voter ID</th>
                <th class="p-4">Choice</th>
                <th class="p-4">Time</th>
                <th class="p-4">Action</th>
            </tr>
            <?php foreach ($votes as $v): ?>
            <tr class="border-b border-white/5 text-sm">
                <td class="p-4"><?php echo $v['voter_id']; ?></td>
                <td class="p-4 text-blue-400 font-bold"><?php echo $v['nama_kandidat']; ?></td>
                <td class="p-4 text-slate-500"><?php echo $v['waktu_voting']; ?></td>
                <td class="p-4">
                    <form method="POST" onsubmit="return confirm('DELETE THIS VOTE PERMANENTLY?')">
                        <input type="hidden" name="delete_vote_id" value="<?php echo $v['id']; ?>">
                        <button class="text-red-500 hover:underline uppercase text-[10px] font-bold">Purge Vote</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>