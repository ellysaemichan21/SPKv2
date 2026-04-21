<?php 
session_start();
// Use your new high-end header
require_once 'header2.php'; 
?>

<main class="min-h-screen bg-dot-pattern flex items-center justify-center px-8 relative overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-[0.03] select-none">
        <h1 class="font-oswald text-[25vw] leading-none uppercase">FUTURE</h1>
    </div>

    <div class="relative z-10 text-center max-w-4xl reveal-pop">
        <div class="inline-flex items-center gap-4 px-6 py-2 rounded-full bg-white border-2 border-slate-100 mb-12 shadow-sm">
            <span class="flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-3 w-3 rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-600"></span>
            </span>
            <span class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-500">System Expansion Protocol</span>
        </div>

        <h1 class="text-slate-900 font-oswald text-7xl md:text-9xl uppercase tracking-tighter leading-[0.85] mb-8">
            Regional <br><span class="text-blue-600 italic font-light">Governance.</span>
        </h1>

        <p class="text-slate-500 font-mono text-sm md:text-base uppercase tracking-[0.4em] mb-16 leading-relaxed">
            Module under high-integrity development. <br> 
            <span class="text-slate-300">Target Deployment: Q4 2026</span>
        </p>

        <div class="flex flex-col items-center gap-6">
            <a href="ballot.php" class="group relative inline-flex items-center gap-4 text-slate-900 font-bold text-xs md:text-sm uppercase tracking-[0.4em] pb-2 overflow-hidden">
                <span class="relative z-10 transition-colors group-hover:text-blue-600">Return to General Election</span>
                <div class="absolute bottom-0 left-0 w-full h-0.5 bg-slate-900 transform translate-x-[-100%] group-hover:translate-x-0 transition-transform duration-500"></div>
                <div class="absolute bottom-0 left-0 w-full h-0.5 bg-blue-600 transform translate-x-[-200%] group-hover:translate-x-0 transition-transform duration-700 delay-100"></div>
            </a>
        </div>
    </div>
</main>

<?php require_once 'footer2.php'; ?>