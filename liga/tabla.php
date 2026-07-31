<?php include 'header.php'; ?>

<main class="container mx-auto px-4 py-12 max-w-7xl min-h-[60vh]">
    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
        
        <h2 class="font-sport font-black text-3xl text-indigo-900 uppercase italic mb-8">Tabla General</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-slate-400 uppercase tracking-widest bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-bold">Pos</th>
                        <th class="px-4 py-3 font-bold">Equipo</th>
                        <th class="px-4 py-3 font-bold text-center">PJ</th>
                        <th class="px-4 py-3 font-bold text-center">PG</th>
                        <th class="px-4 py-3 font-bold text-center">PE</th>
                        <th class="px-4 py-3 font-bold text-center">PP</th>
                        <th class="px-4 py-3 font-bold text-center">GF</th>
                        <th class="px-4 py-3 font-bold text-center">GC</th>
                        <th class="px-4 py-3 font-bold text-center">DIF</th>
                        <th class="px-4 py-3 font-bold text-center text-indigo-600">PTS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                        <td class="px-4 py-4 font-bold text-emerald-500 text-lg">1</td>
                        <td class="px-4 py-4 flex items-center gap-3">
                            <img src="assets/images/sict.png" class="w-8 h-8 rounded-full border border-slate-200">
                            <span class="font-bold text-indigo-700">SICT</span>
                        </td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">18</td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">14</td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">2</td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">2</td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">45</td>
                        <td class="px-4 py-4 text-center font-medium text-slate-500">12</td>
                        <td class="px-4 py-4 text-center font-bold text-emerald-500">+33</td>
                        <td class="px-4 py-4 text-center">
                            <span class="bg-indigo-600 text-white font-black px-3 py-1 rounded-lg">44</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>