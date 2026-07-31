<?php
// panel.php
session_start();
require_once 'conexion.php';
require_once 'config_sistema.php'; // Leer fase actual

// Proteger ruta
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Saber si soy Super Admin
$es_super_admin = (isset($_SESSION['admin_rol']) && $_SESSION['admin_rol'] === 'super_admin');
?>
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Súper Panel - Liga SSA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;700&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-sport { font-family: 'Chakra Petch', sans-serif; }
        /* Scrollbar oscuro */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #1a163a; }
        ::-webkit-scrollbar-thumb { background: #2d2962; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #10b981; }
    </style>
</head>
<body class="bg-[#1a163a] text-slate-300 flex h-full overflow-hidden selection:bg-emerald-600 selection:text-white">

    <aside class="w-64 bg-[#1E1B4B] flex flex-col shadow-2xl relative z-20 shrink-0 border-r border-indigo-900/50">
        <div class="p-6 text-center border-b border-indigo-900/50 bg-[#1a163a]">
            <h2 class="text-3xl font-sport font-black italic text-emerald-400 tracking-wide drop-shadow-[0_0_10px_rgba(16,185,129,0.5)]">LIGA SSA</h2>
            <p class="text-[9px] text-slate-500 uppercase tracking-[0.3em] mt-1 font-bold">Plataforma de Gestión</p>
        </div>
        
        <nav class="flex-1 p-4 space-y-1.5 mt-4 overflow-y-auto">
            
            <div class="text-[10px] text-slate-600 uppercase font-black tracking-widest px-4 pt-2 pb-1">Principal</div>
            <a href="panel.php" class="flex items-center gap-3 text-emerald-400 bg-white/5 px-4 py-2.5 rounded-xl font-bold text-sm transition shadow-inner">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i> Dashboard
            </a>

            <div class="text-[10px] text-slate-600 uppercase font-black tracking-widest px-4 pt-4 pb-1">Deportivo</div>
            <a href="admin_equipos.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-shield-halved w-5 text-center group-hover:text-emerald-400"></i> Equipos
            </a>
            <a href="admin_jugadores.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-users w-5 text-center"></i> Jugadores
            </a>

            <?php if (FASE_ACTUAL === 'regular'): ?>
                <a href="admin_fixture.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                    <i class="fa-solid fa-calendar-days w-5 text-center text-amber-400"></i> Fixture / Tabla
                </a>
            <?php else: ?>
                <a href="admin_playoffs.php" class="flex items-center gap-3 text-white bg-red-950/50 hover:bg-red-900/50 px-4 py-2.5 rounded-xl font-medium text-sm transition border border-red-800/50">
                    <i class="fa-solid fa-trophy w-5 text-center text-red-400"></i> Playoffs
                </a>
            <?php endif; ?>

            <a href="admin_mvps.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-star w-5 text-center text-amber-400"></i> MVPs
            </a>

            <div class="text-[10px] text-slate-600 uppercase font-black tracking-widest px-4 pt-4 pb-1">Contenido Web</div>
            <a href="admin_avisos.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-bullhorn w-5 text-center"></i> Avisos
            </a>
            <a href="admin_banners.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-images w-5 text-center"></i> Banners
            </a>
            <a href="admin_socios.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-handshake w-5 text-center"></i> Socios
            </a>
            <a href="admin_galerias.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-2.5 rounded-xl font-medium text-sm transition">
                <i class="fa-solid fa-camera w-5 text-center"></i> Galerías
            </a>

            <?php if ($es_super_admin): ?>
                <div class="text-[10px] text-red-600 uppercase font-black tracking-widest px-4 pt-4 pb-1">Sistema</div>
                <a href="super_config.php" class="flex items-center gap-3 text-red-300 hover:text-white hover:bg-red-950/50 px-4 py-2.5 rounded-xl font-medium text-sm transition border border-red-900/30">
                    <i class="fa-solid fa-gear w-5 text-center"></i> Configuración
                </a>
                <a href="super_accesos.php" class="flex items-center gap-3 text-red-300 hover:text-white hover:bg-red-950/50 px-4 py-2.5 rounded-xl font-medium text-sm transition border border-red-900/30">
                    <i class="fa-solid fa-user-lock w-5 text-center"></i> Accesos
                </a>
            <?php endif; ?>

        </nav>

        <div class="p-4 border-t border-indigo-900/50 bg-[#1a163a]">
            <a href="logout.php" class="flex items-center justify-center gap-2 text-xs font-bold text-red-400 hover:text-red-300 hover:bg-red-400/10 py-3 rounded-xl transition uppercase tracking-wider">
                <i class="fa-solid fa-power-off"></i> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-10 overflow-y-auto h-full relative">
        
        <header class="flex justify-between items-center mb-8 border-b border-indigo-900/50 pb-6 relative z-10">
            <div>
                <h1 class="text-3xl font-black text-white">Dashboard Deportivo</h1>
                <p class="text-sm text-slate-500 font-medium">Bienvenido al centro de mando de la Liga SSA.</p>
            </div>
            
            <div class="flex items-center gap-4 bg-[#1E1B4B] px-5 py-2.5 rounded-full shadow-inner border border-indigo-900/50">
                <div class="w-9 h-9 rounded-full bg-indigo-950 flex items-center justify-center text-emerald-400 border border-indigo-800">
                    <i class="fa-solid fa-user-shield text-lg"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-sm text-white leading-none"><?php echo $_SESSION['admin_nombre']; ?></span>
                    <span class="text-[9px] font-black <?php echo $es_super_admin ? 'text-red-400' : 'text-emerald-400'; ?> uppercase tracking-widest mt-1">
                        <?php echo $es_super_admin ? 'Súper Administrador' : 'Administrador'; ?>
                    </span>
                </div>
            </div>
        </header>

        <div class="mb-8 p-5 rounded-2xl border flex items-center justify-between <?php echo FASE_ACTUAL === 'regular' ? 'bg-emerald-950/30 border-emerald-800' : 'bg-red-950/30 border-red-800'; ?>">
            <div class="flex items-center gap-4">
                <i class="fa-solid <?php echo FASE_ACTUAL === 'regular' ? 'fa-calendar-days text-emerald-400' : 'fa-trophy text-red-400'; ?> text-3xl"></i>
                <div>
                    <h2 class="text-xl font-sport font-black text-white uppercase italic">
                        Fase Actual: <?php echo FASE_ACTUAL === 'regular' ? 'Temporada Regular' : 'Playoffs'; ?>
                    </h2>
                    <p class="text-xs text-slate-400">El sitio web público mostrará el contenido de esta fase.</p>
                </div>
            </div>
            <?php if ($es_super_admin): ?>
                <a href="super_config.php" class="text-xs bg-white/5 border border-white/10 px-4 py-2 rounded-lg font-bold hover:bg-white/10 transition">Cambiar Fase</a>
            <?php endif; ?>
        </div>

        <div class="bg-[#1E1B4B] p-8 rounded-3xl shadow-xl border border-indigo-900/50 text-center relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-emerald-600 rounded-full blur-[100px] opacity-20 pointer-events-none"></div>
            
            <i class="fa-solid fa-rocket text-5xl text-emerald-400 mb-5"></i>
            <h3 class="text-2xl font-sport font-black text-white uppercase italic mb-2">Sistema Listo</h3>
            <p class="text-slate-400 text-sm max-w-lg mx-auto mb-6">Utiliza el menú lateral para gestionar cada aspecto de la liga. El diseño se adapta para Fase Regular o Playoffs automáticamente.</p>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-3xl mx-auto relative z-10">
                <a href="admin_equipos.php" class="bg-[#1a163a] p-4 rounded-xl border border-indigo-900/50 hover:border-emerald-500 transition group">
                    <i class="fa-solid fa-shield-halved text-2xl mb-2 text-slate-600 group-hover:text-emerald-400"></i>
                    <span class="block text-xs font-bold text-white uppercase">Equipos</span>
                </a>
                <a href="admin_avisos.php" class="bg-[#1a163a] p-4 rounded-xl border border-indigo-900/50 hover:border-emerald-500 transition group">
                    <i class="fa-solid fa-bullhorn text-2xl mb-2 text-slate-600 group-hover:text-emerald-400"></i>
                    <span class="block text-xs font-bold text-white uppercase">Avisos</span>
                </a>
                <?php if (FASE_ACTUAL === 'regular'): ?>
                    <a href="admin_fixture.php" class="bg-[#1a163a] p-4 rounded-xl border border-indigo-900/50 hover:border-amber-500 transition group">
                        <i class="fa-solid fa-calendar-days text-2xl mb-2 text-slate-600 group-hover:text-amber-400"></i>
                        <span class="block text-xs font-bold text-white uppercase">Fixture</span>
                    </a>
                <?php else: ?>
                    <a href="admin_playoffs.php" class="bg-[#1a163a] p-4 rounded-xl border border-red-900/50 hover:border-red-500 transition group">
                        <i class="fa-solid fa-trophy text-2xl mb-2 text-slate-600 group-hover:text-red-400"></i>
                        <span class="block text-xs font-bold text-white uppercase">Playoffs</span>
                    </a>
                <?php endif; ?>
                
                <a href="admin_galerias.php" class="bg-[#1a163a] p-4 rounded-xl border border-indigo-900/50 hover:border-emerald-500 transition group">
                    <i class="fa-solid fa-camera text-2xl mb-2 text-slate-600 group-hover:text-emerald-400"></i>
                    <span class="block text-xs font-bold text-white uppercase">Galería</span>
                </a>
            </div>
        </div>

    </main>

</body>
</html>