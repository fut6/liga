<?php include 'header.php'; ?>

<main class="container mx-auto px-4 py-12 max-w-4xl min-h-[60vh]">
    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-amber-400 to-orange-500"></div>
        
        <h2 class="font-sport font-black text-3xl text-indigo-900 uppercase italic mb-8">Tabla de Goleo</h2>

        <div class="space-y-4">
            <div class="flex items-center justify-between border border-amber-100 bg-amber-50/30 rounded-2xl p-4">
                <div class="flex items-center gap-6">
                    <span class="font-sport font-black text-amber-500 text-3xl italic w-8 text-center">1</span>
                    <img src="assets/images/edgar.jpg" class="w-16 h-16 rounded-full object-cover border-2 border-amber-400 shadow-md">
                    <div class="flex flex-col">
                        <span class="font-black text-slate-900 text-lg uppercase">Edgar Chevalier</span>
                        <span class="font-bold text-indigo-600 text-xs tracking-widest uppercase">SICT</span>
                    </div>
                </div>
                <div class="text-center">
                    <span class="block font-sport font-black text-4xl text-slate-900 leading-none">40</span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Goles</span>
                </div>
            </div>
            
            <div class="flex items-center justify-between border border-slate-100 rounded-2xl p-4 hover:shadow-md transition">
                <div class="flex items-center gap-6">
                    <span class="font-sport font-bold text-slate-300 text-2xl italic w-8 text-center">2</span>
                    <img src="assets/images/player2.jpg" class="w-12 h-12 rounded-full object-cover border border-slate-200">
                    <div class="flex flex-col">
                        <span class="font-bold text-slate-800 uppercase">Max Alvarado</span>
                        <span class="font-bold text-slate-400 text-[10px] tracking-widest uppercase">Hosp. Gral.</span>
                    </div>
                </div>
                <span class="font-sport font-black text-2xl text-slate-700">22</span>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>