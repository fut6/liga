<?php include 'header.php'; ?>

<main class="container mx-auto px-4 py-12 max-w-5xl min-h-[60vh]">
    <div class="bg-indigo-950 rounded-[2.5rem] p-8 lg:p-12 shadow-2xl relative overflow-hidden text-white border-4 border-indigo-900/50">
        <div class="absolute top-0 right-0 w-64 h-64 bg-emerald-600 rounded-full blur-[100px] opacity-20"></div>
        
        <div class="relative z-10">
            <h2 class="font-sport font-black text-4xl uppercase italic mb-8">Calendario Oficial</h2>

            <div class="mb-10">
                <div class="flex items-center gap-4 mb-6">
                    <h3 class="font-black text-emerald-400 text-lg uppercase tracking-widest">Jornada 19</h3>
                    <div class="flex-grow h-px bg-white/20"></div>
                </div>

                <div class="space-y-4">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 flex flex-col md:flex-row justify-between items-center hover:bg-white/10 transition gap-4">
                        <div class="flex items-center gap-4 w-full md:w-2/5 justify-end">
                            <span class="font-bold uppercase text-right">RH SSA</span>
                            <img src="assets/images/rh.png" class="w-8 h-8 rounded-full bg-white">
                        </div>
                        
                        <div class="flex flex-col items-center w-full md:w-1/5">
                            <span class="text-[10px] text-slate-400 font-bold mb-1 uppercase tracking-widest">27 Ene • Cancha 1</span>
                            <span class="bg-emerald-500 text-indigo-950 text-[10px] font-black px-3 py-1 rounded uppercase">11:00 AM</span>
                        </div>

                        <div class="flex items-center gap-4 w-full md:w-2/5 justify-start">
                            <img src="assets/images/cesama.png" class="w-8 h-8 rounded-full bg-white">
                            <span class="font-bold uppercase text-left">CESAMA</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>