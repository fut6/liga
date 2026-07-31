<?php include 'header.php'; ?>

<main class="relative w-full min-h-[75vh] flex items-center justify-center py-12 px-4 overflow-hidden bg-indigo-950">
    
    <div class="absolute top-0 left-10 w-72 h-72 bg-purple-600 rounded-full blur-[100px] opacity-30 pointer-events-none"></div>
    <div class="absolute bottom-0 right-10 w-72 h-72 bg-emerald-600 rounded-full blur-[100px] opacity-20 pointer-events-none"></div>

    <div class="bg-white p-10 md:p-12 rounded-[2.5rem] shadow-2xl w-full max-w-md relative z-10 border-t-8 border-emerald-500 transform transition-all">
        
        <div class="text-center mb-10">
            <div class="flex justify-center mb-4">
                <div class="bg-indigo-50 p-4 rounded-full border border-indigo-100">
                    <i class="fa-solid fa-user-shield text-3xl text-indigo-900"></i>
                </div>
            </div>
            <h2 class="text-3xl font-sport font-black text-indigo-900 mb-1 text-center uppercase italic">Hola Admin</h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Ingresa tus credenciales</p>
        </div>
        
        <form action="procesar_login.php" method="POST" class="space-y-6">
            
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-envelope text-slate-400 group-focus-within:text-indigo-600 transition-colors"></i>
                </div>
                <input type="email" name="email" id="email" required
                    class="w-full pl-12 pr-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all text-slate-700 placeholder-slate-300" 
                    placeholder="usuario@liga.com">
            </div>
            
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-lock text-slate-400 group-focus-within:text-indigo-600 transition-colors"></i>
                </div>
                <input type="password" name="password" id="password" required
                    class="w-full pl-12 pr-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl outline-none focus:border-indigo-600 focus:bg-white text-sm font-bold transition-all text-slate-700 placeholder-slate-300" 
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between px-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 text-emerald-500 rounded border-slate-300 focus:ring-emerald-500 accent-emerald-500">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Recordarme</span>
                </label>
                <a href="#" class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 uppercase tracking-wider transition-colors">
                    ¿Olvidaste tu clave?
                </a>
            </div>
            
            <button type="submit" 
                class="w-full bg-indigo-900 text-white font-black py-4 rounded-2xl hover:bg-indigo-800 transition-all shadow-xl shadow-indigo-900/20 uppercase tracking-widest text-xs mt-4 transform active:scale-95 border border-indigo-800 flex justify-center items-center gap-3">
                Ingresar al Panel <i class="fa-solid fa-arrow-right-to-bracket"></i>
            </button>

            <div class="text-center mt-6">
                <a href="index.php" class="text-[10px] font-bold text-slate-400 hover:text-emerald-500 uppercase tracking-widest transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Volver al sitio
                </a>
            </div>

        </form>
    </div>

</main>

<?php include 'footer.php'; ?>