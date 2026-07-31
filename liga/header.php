<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liga de fut 6 SSA - Oficial</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;600;700;800&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; transition: background-color 0.5s, color 0.5s; }
        .font-sport { font-family: 'Chakra Petch', sans-serif; }
        .floating-btn { animation: float 3s ease-in-out infinite; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        /* Gradiente para el borde del avatar del MVP */
        .avatar-gradient { background: linear-gradient(white, white) padding-box, linear-gradient(to right, #8b5cf6, #f97316) border-box; border: 4px solid transparent; }
    </style>
</head>
<body class="text-slate-800 antialiased selection:bg-indigo-600 selection:text-white">

    <header class="bg-indigo-950 text-white sticky top-0 z-50 shadow-2xl border-b-4 border-emerald-500">
        <nav class="container mx-auto px-4 h-20 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="bg-white/10 p-2 rounded-xl group-hover:rotate-6 transition-transform border border-white/10">
                    <img src="assets/images/logo2.png" class="h-8 w-8 brightness-200">
                </div>
                <div class="flex flex-col">
                    <span class="font-sport font-black text-2xl italic tracking-wide leading-none">LIGA<span class="text-emerald-400">SSA</span></span>
                    <span class="text-[8px] font-bold text-indigo-300 uppercase tracking-[0.3em] leading-none ml-0.5">Oficial</span>
                </div>
            </a>
            <div class="hidden md:flex gap-8 text-[11px] font-black uppercase tracking-[0.15em] items-center text-slate-300">
                <a href="index.php" class="text-emerald-400 relative after:content-[''] after:block after:w-full after:h-0.5 after:bg-emerald-400 after:absolute after:-bottom-2">Inicio</a>
                <a href="tabla.php" class="hover:text-emerald-400 transition">Tabla</a>
                <a href="goleo.php" class="hover:text-emerald-400 transition">Goleo</a>
                <a href="equipos.php" class="hover:text-emerald-400 transition">Equipos</a>
                <a href="jornadas.php" class="hover:text-emerald-400 transition">Jornadas</a>
                <a href="galeria.php" class="hover:text-emerald-400 transition">Galería</a>
                <a href="informacion.php" class="bg-white/10 border border-white/20 px-4 py-2 rounded-full hover:bg-emerald-400 hover:text-indigo-900 transition">Info</a>
            </div>
            <button id="mobile-toggle" class="md:hidden text-2xl focus:outline-none"><i class="fa-solid fa-bars"></i></button>
        </nav>
    </header>