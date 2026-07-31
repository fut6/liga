<?php include 'header.php'; ?>

<main class="container mx-auto px-4 py-12 max-w-5xl min-h-[60vh]">
    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-red-500 to-rose-600"></div>
        
        <h2 class="font-sport font-black text-3xl text-indigo-900 uppercase italic mb-8">Información y Sanciones</h2>

        <div class="mb-12">
            <h3 class="font-black text-xl uppercase mb-4 text-slate-800 border-b pb-2">Jugadores Suspendidos</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between bg-rose-50 p-4 rounded-xl border border-rose-100">
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-6 bg-red-500 rounded-sm shadow-sm transform -rotate-12"></div>
                        <div class="flex flex-col">
                            <span class="font-bold text-slate-900">JUAN PÉREZ</span>
                            <span class="text-xs text-slate-500 font-medium">Tarjeta Roja Directa</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="block font-black text-red-600">1 PARTIDO</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Equipo: CESAMA</span>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="font-black text-xl uppercase mb-4 text-slate-800 border-b pb-2">Avisos Generales</h3>
            <div class="prose prose-slate max-w-none text-sm font-medium text-slate-600">
                <p>1. Es obligatorio presentar la credencial oficial antes de iniciar cada encuentro.</p>
                <p>2. El tiempo de tolerancia para no perder por default (W.O.) es de 15 minutos exactos.</p>
                <p>3. Queda prohibido el uso de tacos con tachones de aluminio por seguridad de los jugadores.</p>
            </div>
        </div>

    </div>
</main>

<?php include 'footer.php'; ?>