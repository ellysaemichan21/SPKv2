<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'authenticated') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOTE.HUB | Mega Session Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Space+Mono&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; color: #0f172a; font-family: 'Space Mono', monospace; }
        .font-oswald { font-family: 'Oswald', sans-serif; }
        .bg-grid-light { background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 30px 30px; }
        textarea::-webkit-scrollbar { width: 8px; }
        textarea::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        textarea::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    </style>
</head>
<body class="bg-grid-light min-h-screen relative pb-32">

    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[600px] bg-blue-100/50 rounded-full blur-[150px] pointer-events-none z-0"></div>

    <nav class="border-b border-slate-200 bg-white/80 backdrop-blur-md sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="ballot.php" class="text-slate-400 hover:text-blue-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <div class="w-px h-6 bg-slate-200 mx-2"></div>
                <h1 class="font-oswald text-xl uppercase tracking-widest text-slate-800">Mega <span class="text-blue-600 italic">Builder.</span></h1>
            </div>
            <div class="font-mono text-[10px] text-blue-600 uppercase tracking-[0.3em] flex items-center gap-2 font-bold">
                <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                Full Event Initialization
            </div>
        </div>
    </nav>

    <main class="relative z-10 max-w-5xl mx-auto px-6 pt-12">
        
        <div class="mb-12">
            <h2 class="font-oswald text-5xl md:text-6xl uppercase tracking-tighter mb-2 text-slate-900">Define <span class="text-blue-600 italic">The Universe.</span></h2>
            <p class="text-[10px] md:text-xs text-slate-500 uppercase tracking-[0.3em] font-bold">Establish the election story, security protocols, and deploy all candidate nodes.</p>
        </div>

        <form action="submit_mega_session.php" method="POST" enctype="multipart/form-data" class="space-y-12">
            
            <div class="bg-white border border-slate-200 p-8 md:p-12 rounded-[2.5rem] shadow-xl">
                <div class="flex items-center gap-3 mb-8 border-b border-slate-100 pb-4">
                    <div class="w-8 h-8 bg-slate-900 text-white rounded flex items-center justify-center font-bold text-sm">01</div>
                    <h3 class="font-oswald text-2xl uppercase tracking-widest text-slate-800">The Event Directives</h3>
                </div>

                <div class="space-y-6">
                    <div class="group">
                        <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-blue-600 transition-colors">Session Title (Nama Pemilihan)</label>
                        <input type="text" name="judul_sesi" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-4 text-slate-900 font-bold outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all text-xl" placeholder="e.g., Pemilihan Ketua BEM 2026">
                    </div>

                    <div class="group">
                        <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2 group-focus-within:text-blue-600 transition-colors">Event Backstory (The Lore/Why it matters)</label>
                        <textarea name="deskripsi_cerita" rows="6" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-4 text-slate-900 outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all resize-none leading-relaxed" placeholder="Write the grand narrative. Why are the voters here? What is at stake?"></textarea>
                    </div>

                </div>
            </div>

            <div class="space-y-6 pt-6 border-t border-slate-100 mt-8">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded flex items-center justify-center font-bold text-xs">03</div>
        <h3 class="font-oswald text-xl uppercase tracking-widest text-slate-800">Mission Timers</h3>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="group">
            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Start Time (Waktu Mulai)</label>
            <input type="datetime-local" name="waktu_mulai" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
        </div>
        <div class="group">
            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">End Time (Waktu Selesai)</label>
            <input type="datetime-local" name="waktu_selesai" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
        </div>
    </div>
</div>

            <div id="candidates_wrapper" class="space-y-8">
                <div class="candidate-box bg-white border-2 border-blue-100 p-8 md:p-10 rounded-[2.5rem] shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-blue-600 text-white font-oswald uppercase tracking-widest px-6 py-2 rounded-bl-2xl font-bold">Kandidat 1</div>
                    
                    <div class="grid md:grid-cols-2 gap-8 mt-6">
                        <div class="space-y-6">
                            <div class="group">
                                <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Full Name</label>
                                <input type="text" name="nama_kandidat[]" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
                            </div>
                            <div class="group">
                                <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Tagline / Motto</label>
                                <input type="text" name="tagline_kandidat[]" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
                            </div>
                            <div class="group">
                                <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Candidate Photo (Wajib)</label>
                                <input type="file" name="foto_kandidat[]" required accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all">
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="group">
                                <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Visi (Vision)</label>
                                <textarea name="visi_kandidat[]" rows="3" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                            </div>
                            <div class="group">
                                <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Misi (Mission)</label>
                                <textarea name="misi_kandidat[]" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" onclick="addCandidate()" class="w-full py-6 rounded-[2rem] border-2 border-dashed border-slate-300 text-slate-500 font-bold text-[11px] uppercase tracking-[0.5em] hover:bg-slate-50 hover:border-blue-500 hover:text-blue-600 transition-all flex items-center justify-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kandidat Baru
            </button>

            <div class="pt-12">
                <div class="mb-8 p-6 bg-slate-900/5 border border-slate-200 rounded-2xl">
                    
                    <label class="block font-mono text-[10px] text-slate-500 uppercase tracking-widest mb-2 font-bold">Node Security Level</label>
                    <select name="tipe_akses" id="tipe_akses" onchange="toggleRules()" required class="w-full bg-white border-2 border-slate-200 rounded-xl px-4 py-3 font-mono text-[11px] uppercase tracking-widest outline-none focus:border-blue-500 transition-all mb-4">
                        <option value="public">Public (Open Grid)</option>
                        <option value="private">Private (Strict Rule Check)</option>
                    </select>

                    <div id="rule_container" class="hidden space-y-4 pt-4 border-t border-slate-200">
                        <div>
                            <label class="block font-mono text-[10px] text-slate-500 uppercase tracking-widest mb-2 font-bold">Secret Access Code</label>
                            <input type="text" name="kode_akses" id="kode_akses" placeholder="e.g. SECRET23" class="w-full bg-white border-2 border-slate-200 rounded-xl px-4 py-3 font-mono text-[11px] uppercase tracking-widest outline-none focus:border-blue-500">
                        </div>

                        <p class="font-mono text-[10px] text-orange-500 uppercase tracking-widest font-bold">Identity Math Rules:</p>
                        <div class="grid grid-cols-4 gap-2">
                            <div class="col-span-2 md:col-span-1">
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Batch (e.g. 23)</label>
                                <input type="text" name="rule_year" id="rule_year" class="w-full bg-white border-2 border-slate-200 rounded-xl px-3 py-2 font-mono text-xs focus:border-blue-500 outline-none">
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Dept (e.g. 02050)</label>
                                <input type="text" name="rule_dept" id="rule_dept" class="w-full bg-white border-2 border-slate-200 rounded-xl px-3 py-2 font-mono text-xs focus:border-blue-500 outline-none">
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">Start No (105)</label>
                                <input type="number" name="rule_start" id="rule_start" class="w-full bg-white border-2 border-slate-200 rounded-xl px-3 py-2 font-mono text-xs focus:border-blue-500 outline-none">
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <label class="block font-mono text-[9px] text-slate-400 uppercase tracking-widest mb-1">End No (150)</label>
                                <input type="number" name="rule_end" id="rule_end" class="w-full bg-white border-2 border-slate-200 rounded-xl px-3 py-2 font-mono text-xs focus:border-blue-500 outline-none">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="w-full py-8 rounded-[2rem] bg-slate-900 text-white font-bold text-sm uppercase tracking-[0.5em] hover:bg-blue-600 transition-all shadow-2xl hover:shadow-blue-500/40 hover:-translate-y-2">
                    Transmit Complete Event Payload
                </button>
            </div>
            
        </form>
    </main>

    <script>
        let candidateCount = 1;

        function toggleRules() {
            const type = document.getElementById('tipe_akses').value;
            const container = document.getElementById('rule_container');
            const inputs = ['kode_akses', 'rule_year', 'rule_dept', 'rule_start', 'rule_end'];
            
            if (type === 'private') {
                container.classList.remove('hidden');
                inputs.forEach(id => document.getElementById(id).setAttribute('required', 'required'));
            } else {
                container.classList.add('hidden');
                inputs.forEach(id => {
                    let el = document.getElementById(id);
                    el.removeAttribute('required');
                    el.value = '';
                });
            }
        }
        toggleRules();

        // THE MAGIC: Adds a new candidate block dynamically
        function addCandidate() {
            candidateCount++;
            const wrapper = document.getElementById('candidates_wrapper');
            
            const newBlock = document.createElement('div');
            newBlock.className = 'candidate-box bg-white border border-slate-200 p-8 md:p-10 rounded-[2.5rem] shadow-lg relative overflow-hidden mt-8 reveal-pop';
            newBlock.id = `candidate_box_${candidateCount}`;
            
            newBlock.innerHTML = `
                <div class="absolute top-0 right-0 bg-slate-800 text-white font-oswald uppercase tracking-widest px-6 py-2 rounded-bl-2xl font-bold flex items-center gap-4">
                    Kandidat ${candidateCount}
                    <button type="button" onclick="removeCandidate(${candidateCount})" class="text-red-400 hover:text-red-300 ml-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8 mt-6">
                    <div class="space-y-6">
                        <div class="group">
                            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Full Name</label>
                            <input type="text" name="nama_kandidat[]" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
                        </div>
                        <div class="group">
                            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Tagline / Motto</label>
                            <input type="text" name="tagline_kandidat[]" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all">
                        </div>
                        <div class="group">
                            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Candidate Photo (Wajib)</label>
                            <input type="file" name="foto_kandidat[]" required accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 transition-all">
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="group">
                            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Visi (Vision)</label>
                            <textarea name="visi_kandidat[]" rows="3" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                        </div>
                        <div class="group">
                            <label class="block text-[9px] text-slate-500 font-bold uppercase tracking-[0.3em] mb-2">Misi (Mission)</label>
                            <textarea name="misi_kandidat[]" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-blue-500 transition-all resize-none"></textarea>
                        </div>
                    </div>
                </div>
            `;
            
            wrapper.appendChild(newBlock);
        }

        // Removes a specific candidate block if the editor makes a mistake
        function removeCandidate(id) {
            const box = document.getElementById(`candidate_box_${id}`);
            if (box) {
                box.remove();
            }
        }
    </script>
</body>
</html>