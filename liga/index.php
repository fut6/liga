<?php include 'header.php'; ?>

<style>
    /* Animación de Patrocinadores */
    @keyframes scrollSponsors {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .carousel-track { display: flex; width: 200%; animation: scrollSponsors 10s linear infinite; }
    .carousel-track:hover { animation-play-state: paused; }

    /* Animación Cinta de Resultados */
    @keyframes ticker {
        0% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
    .animate-ticker { display: inline-block; white-space: nowrap; animation: ticker 25s linear infinite; padding-right: 100%; }
</style>

<div class="bg-indigo-900 border-b border-indigo-800 text-white overflow-hidden py-2 relative z-10 shadow-md">
    <div class="container mx-auto max-w-7xl px-4 flex items-center">
        <div class="bg-emerald-500 text-indigo-950 text-[10px] font-black uppercase px-3 py-1 rounded shadow-sm z-20 whitespace-nowrap mr-4">
            Últimos Resultados
        </div>
        <div class="overflow-hidden w-full relative">
            <div class="animate-ticker text-[11px] font-bold tracking-widest text-emerald-100 flex gap-8">
                <span>SICT <b class="text-white">2 - 1</b> CONTRALORÍA</span> • 
                <span>RH SSA <b class="text-white">0 - 0</b> CESAMA</span> • 
                <span>HOSP. GRAL. <b class="text-white">3 - 1</b> PLANEACIÓN</span> • 
                <span>SINDICATO <b class="text-white">1 - 2</b> JURISDICCIÓN</span> • 
                <span>VECTORES <b class="text-white">4 - 0</b> ALMACÉN</span>
            </div>
        </div>
    </div>
</div>

<main class="container mx-auto px-4 py-8 lg:py-12 max-w-7xl space-y-8 lg:space-y-12 overflow-hidden">

    <div class="flex flex-col lg:flex-row w-full rounded-[2.5rem] overflow-hidden shadow-2xl bg-indigo-950 border-4 border-indigo-900/50">
        
        <aside class="w-full lg:w-[35%] p-6 lg:p-10 flex flex-col justify-center relative bg-gradient-to-b from-indigo-950 to-[#110e2d]">
            <div class="mb-8 lg:mb-10 text-center overflow-hidden relative w-full">
                <div class="carousel-track items-center gap-8">
                    <img src="assets/images/sponsor1.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                    <img src="assets/images/sponsor2.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                    <img src="assets/images/sponsor3.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                    <img src="assets/images/sponsor1.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                    <img src="assets/images/sponsor2.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                    <img src="assets/images/sponsor3.png" alt="Sponsor" class="h-10 lg:h-12 w-auto object-contain brightness-0 invert opacity-60 hover:opacity-100 transition">
                </div>
                <p class="text-[9px] font-black uppercase tracking-[0.3em] text-emerald-500 mt-6">Patrocinadores Oficiales</p>
            </div>

            <div class="flex items-center gap-4 mb-6">
                <hr class="flex-grow border-white/20">
                <h3 class="font-sport font-black text-base lg:text-lg text-white uppercase italic tracking-wider">Gran Final</h3>
                <hr class="flex-grow border-white/20">
            </div>

            <div class="bg-white rounded-2xl p-5 shadow-lg relative">
                <div class="flex justify-between items-center mb-4 border-b border-slate-100 pb-2">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Por el Título</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">27 Ene. 2025</p>
                </div>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <img src="assets/images/sict.png" alt="SICT" class="w-6 h-6 rounded-full border border-slate-200">
                            <span class="font-bold text-sm lg:text-base text-slate-800">SICT</span>
                        </div>
                        <span class="font-sport font-black text-xl text-slate-900">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <img src="assets/images/contra.png" alt="CONTRA" class="w-6 h-6 rounded-full border border-slate-200">
                            <span class="font-bold text-sm lg:text-base text-slate-800">CONTRALORÍA</span>
                        </div>
                        <span class="font-sport font-black text-xl text-slate-900">0</span>
                    </div>
                </div>
                <div class="mt-5 flex justify-end">
                    <span class="text-[9px] bg-indigo-900 text-white px-3 py-1 rounded-full font-black uppercase tracking-widest">Por Jugar</span>
                </div>
            </div>
        </aside>

        <section class="w-full lg:w-[65%] relative min-h-[400px] lg:min-h-[600px] group">
            <img src="assets/images/header-imagen.jpg" alt="Noticia Principal" class="absolute inset-0 w-full h-full object-cover object-top opacity-90 group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-indigo-950 via-indigo-950/50 to-transparent"></div>
            
            <div class="absolute bottom-0 left-0 w-full p-6 md:p-8 lg:p-12 z-20">
                <h1 class="font-sport font-black text-2xl md:text-4xl lg:text-5xl text-white uppercase italic leading-tight mb-3 lg:mb-4 drop-shadow-lg">
                    De la fase regular a la final del torneo
                </h1>
                <p class="text-indigo-100 text-xs md:text-sm lg:text-base font-medium max-w-2xl leading-relaxed hidden md:block">
                    SICT y CONTRALORÍA se enfrentan en un duelo épico para coronarse como los campeones absolutos de la Liga SSA.
                </p>
                <div class="mt-6 lg:mt-8 flex justify-start items-center">
                    <a href="#" class="inline-block bg-emerald-500 text-indigo-950 px-6 py-3 rounded-full text-[10px] md:text-xs font-black uppercase tracking-widest hover:bg-white transition shadow-xl">Leer Previa</a>
                </div>
            </div>
        </section>
    </div>

    <div class="grid lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 bg-white rounded-[2.5rem] p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row items-center gap-6 md:gap-8 hover:shadow-2xl transition duration-500 relative z-10">
            <div class="absolute top-0 left-0 w-2 h-full bg-gradient-to-b from-amber-400 to-orange-500 md:rounded-l-[2.5rem]"></div>
            <div class="shrink-0 relative md:pl-4">
                <img src="assets/images/edgar.jpg" alt="Edgar" class="w-24 h-24 md:w-32 md:h-32 rounded-full object-cover avatar-gradient z-10 relative">
                <div class="absolute -bottom-2 right-0 bg-indigo-900 text-white text-[9px] md:text-[10px] font-black uppercase px-3 py-1 rounded-full border-2 border-white z-20">MVP</div>
            </div>
            <div class="flex-1 text-center md:text-left">
                <h3 class="font-sport font-black text-lg md:text-xl text-slate-300 uppercase italic mb-1">Jugador Destacado</h3>
                <h2 class="font-sport font-black text-2xl md:text-3xl text-indigo-900 uppercase italic leading-none mb-1">EDGAR CHEVALIER</h2>
                <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mb-3">SICT</p>
                <p class="text-xs md:text-sm text-slate-500 italic pb-2">"Liderando la ofensiva con goles clave en la temporada."</p>
                <div class="flex justify-center md:justify-start gap-8 mt-2">
                    <div>
                        <span class="block font-sport font-black text-xl md:text-2xl text-slate-900">40</span>
                        <span class="text-[8px] md:text-[9px] font-bold text-slate-400 uppercase tracking-widest">Goles Totales</span>
                    </div>
                    <div>
                        <span class="block font-sport font-black text-xl md:text-2xl text-emerald-500">8.8</span>
                        <span class="text-[8px] md:text-[9px] font-bold text-slate-400 uppercase tracking-widest">Rating</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 bg-indigo-950 rounded-[2.5rem] p-6 lg:p-8 shadow-2xl relative overflow-hidden group text-white">
            <div class="absolute top-0 right-0 w-32 h-32 bg-purple-600 rounded-full blur-[50px] opacity-20"></div>
            <div class="flex items-center gap-3 mb-6">
                <i class="fa-solid fa-bullhorn text-emerald-400 text-xl"></i>
                <h3 class="font-sport font-black text-xl uppercase italic">Comunicados</h3>
            </div>
            <div class="space-y-4">
                <div class="bg-white/5 border-l-4 border-emerald-500 rounded-r-xl p-3 hover:bg-white/10 transition">
                    <p class="text-[9px] text-emerald-400 font-bold tracking-widest uppercase mb-1">Junta de Capitanes</p>
                    <p class="text-xs text-slate-300 font-medium leading-tight">Este viernes 24 a las 18:00 hrs para definir reglas de liguilla.</p>
                </div>
                <div class="bg-white/5 border-l-4 border-amber-500 rounded-r-xl p-3 hover:bg-white/10 transition">
                    <p class="text-[9px] text-amber-400 font-bold tracking-widest uppercase mb-1">Aviso de Cancha</p>
                    <p class="text-xs text-slate-300 font-medium leading-tight">Se prohíbe el uso de tacos de aluminio de forma definitiva.</p>
                </div>
            </div>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 lg:gap-8">
        
        <a href="tabla.php" class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all block">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-sport font-black text-lg uppercase text-slate-900 italic">Tabla</h3>
                <i class="fa-solid fa-arrow-right text-indigo-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"></i>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2"><span class="font-bold text-emerald-500 text-sm">1</span><img src="assets/images/sict.png" class="w-6 h-6 rounded-full"><span class="font-bold text-indigo-700 text-xs">SICT</span></div>
                    <span class="bg-indigo-600 text-white font-black text-[10px] px-2 py-0.5 rounded-lg w-8 text-center">44</span>
                </div>
                <div class="flex justify-between items-center border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2"><span class="font-bold text-emerald-500 text-sm">2</span><img src="assets/images/contra.png" class="w-6 h-6 rounded-full"><span class="font-bold text-indigo-700 text-xs">CONT</span></div>
                    <span class="bg-indigo-600 text-white font-black text-[10px] px-2 py-0.5 rounded-lg w-8 text-center">41</span>
                </div>
            </div>
        </a>

        <a href="goleo.php" class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all block">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-amber-400 to-orange-500"></div>
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-sport font-black text-lg uppercase text-slate-900 italic">Goleo</h3>
                <i class="fa-solid fa-arrow-right text-orange-400 group-hover:text-orange-600 group-hover:translate-x-1 transition-all"></i>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2">
                        <img src="assets/images/edgar.jpg" class="w-8 h-8 rounded-full object-cover">
                        <div class="flex flex-col"><span class="font-bold text-slate-900 text-[10px]">E. CHEVALIER</span></div>
                    </div>
                    <span class="font-sport font-black text-lg text-slate-900">40</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2">
                        <img src="assets/images/player2.jpg" class="w-8 h-8 rounded-full object-cover">
                        <div class="flex flex-col"><span class="font-bold text-slate-900 text-[10px]">M. ALVARADO</span></div>
                    </div>
                    <span class="font-sport font-black text-lg text-slate-900">22</span>
                </div>
            </div>
        </a>

        <a href="informacion.php" class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all block">
            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-red-500 to-rose-600"></div>
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-sport font-black text-lg uppercase text-slate-900 italic">Sanciones</h3>
                <i class="fa-solid fa-arrow-right text-red-400 group-hover:text-red-600 group-hover:translate-x-1 transition-all"></i>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-4 bg-red-500 rounded-sm shadow-sm transform -rotate-12"></div>
                        <div class="flex flex-col"><span class="font-bold text-slate-900 text-[10px]">J. PÉREZ</span><span class="text-[8px] text-slate-400">1 Partido</span></div>
                    </div>
                    <span class="text-[9px] font-bold text-slate-500">CESAMA</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-50 pb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-4 bg-yellow-400 rounded-sm shadow-sm transform -rotate-12"></div>
                        <div class="flex flex-col"><span class="font-bold text-slate-900 text-[10px]">L. GÓMEZ</span><span class="text-[8px] text-slate-400">Acumulación</span></div>
                    </div>
                    <span class="text-[9px] font-bold text-slate-500">RH SSA</span>
                </div>
            </div>
        </a>

        <a href="jornadas.php" class="bg-indigo-950 rounded-3xl p-6 shadow-2xl relative overflow-hidden group text-white hover:shadow-indigo-500/30 hover:-translate-y-1 transition-all block border border-indigo-900/50">
            <div class="flex justify-between items-center mb-5">
                <h3 class="font-sport font-black text-lg uppercase italic">Jornadas</h3>
                <i class="fa-solid fa-arrow-right text-emerald-400 group-hover:text-emerald-300 group-hover:translate-x-1 transition-all"></i>
            </div>
            <div class="space-y-3">
                <div class="bg-white/5 border border-white/10 rounded-lg p-2 flex justify-between items-center group-hover:bg-white/10 transition-colors">
                    <span class="font-bold text-[9px] w-1/3">RH SSA</span>
                    <span class="bg-emerald-500 text-indigo-950 text-[8px] font-black px-1.5 py-0.5 rounded">11 AM</span>
                    <span class="font-bold text-[9px] w-1/3 text-right">CESAMA</span>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-lg p-2 flex justify-between items-center group-hover:bg-white/10 transition-colors">
                    <span class="font-bold text-[9px] w-1/3">HOSP. G.</span>
                    <span class="bg-emerald-500 text-indigo-950 text-[8px] font-black px-1.5 py-0.5 rounded">12 PM</span>
                    <span class="font-bold text-[9px] w-1/3 text-right">PLANEACIÓN</span>
                </div>
            </div>
        </a>

    </div>

    <div class="bg-white rounded-[2.5rem] p-6 lg:p-8 shadow-xl shadow-slate-200/50 border border-slate-100 w-full">
        <div class="flex items-end justify-between mb-6">
            <div>
                <h2 class="text-2xl lg:text-3xl font-sport font-black text-indigo-900 uppercase italic">Galería</h2>
                <p class="text-slate-400 text-xs lg:text-sm mt-1 font-medium tracking-wide">Clic en la foto para ampliar</p>
            </div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 lg:gap-4">
            <img src="assets/images/galeria1.jpg" class="gallery-img w-full h-32 md:h-40 lg:h-48 object-cover rounded-xl shadow-sm hover:scale-105 transition duration-500 cursor-pointer">
            <img src="assets/images/galeria2.jpg" class="gallery-img w-full h-32 md:h-40 lg:h-48 object-cover rounded-xl shadow-sm hover:scale-105 transition duration-500 cursor-pointer">
            <img src="assets/images/galeria3.jpg" class="gallery-img w-full h-32 md:h-40 lg:h-48 object-cover rounded-xl shadow-sm hover:scale-105 transition duration-500 cursor-pointer">
            <img src="assets/images/galeria4.jpg" class="gallery-img w-full h-32 md:h-40 lg:h-48 object-cover rounded-xl shadow-sm hover:scale-105 transition duration-500 cursor-pointer">
        </div>
    </div>

</main>

<div id="lightbox-modal" class="fixed inset-0 bg-indigo-950/95 hidden z-[100] flex items-center justify-center p-4 backdrop-blur-sm opacity-0 transition-opacity duration-300">
    <button id="close-lightbox" class="absolute top-6 right-6 text-white text-4xl hover:text-emerald-400 transition transform hover:rotate-90">&times;</button>
    <img id="lightbox-img" src="" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl border-4 border-white/10 scale-95 transition-transform duration-300">
</div>

<script>
    const images = document.querySelectorAll('.gallery-img');
    const modal = document.getElementById('lightbox-modal');
    const modalImg = document.getElementById('lightbox-img');
    const closeBtn = document.getElementById('close-lightbox');

    // Abrir Lightbox
    images.forEach(img => {
        img.addEventListener('click', () => {
            modalImg.src = img.src;
            modal.classList.remove('hidden');
            // Pequeño retraso para que la animación de opacidad funcione
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modalImg.classList.remove('scale-95');
                modalImg.classList.add('scale-100');
            }, 10);
        });
    });

    // Cerrar Lightbox
    const closeModal = () => {
        modal.classList.add('opacity-0');
        modalImg.classList.remove('scale-100');
        modalImg.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 300);
    };

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if(e.target === modal) closeModal(); });
</script>

<?php include 'footer.php'; ?>