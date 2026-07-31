<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// Obtener equipos para los desplegables
$stmt_equipos = $pdo->query("SELECT id, nombre, logo FROM equipos ORDER BY nombre ASC");
$equipos = $stmt_equipos->fetchAll();

// Obtener los partidos registrados (Con los nombres de los equipos)
$sql_partidos = "SELECT p.*, 
                 e1.nombre AS local_nombre, e1.logo AS local_logo, 
                 e2.nombre AS visita_nombre, e2.logo AS visita_logo 
                 FROM partidos p 
                 LEFT JOIN equipos e1 ON p.equipo_local_id = e1.id 
                 LEFT JOIN equipos e2 ON p.equipo_visitante_id = e2.id 
                 ORDER BY p.jornada ASC, p.fecha ASC";
$stmt_partidos = $pdo->query($sql_partidos);
$partidos = $stmt_partidos->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partidos - Admin Liga SSA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;700&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { font-family: 'Inter', sans-serif; } .font-sport { font-family: 'Chakra Petch', sans-serif; }</style>
</head>
<body class="bg-slate-50 flex min-h-screen">

    <aside class="w-64 bg-indigo-950 text-white flex flex-col shadow-2xl relative z-20 shrink-0">
        <div class="p-8 text-center border-b border-indigo-900/50">
            <h2 class="text-3xl font-sport font-black italic text-emerald-400 tracking-wide">LIGA SSA</h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-[0.2em] mt-1 font-bold">Panel Admin</p>
        </div>
        <nav class="flex-1 p-4 space-y-2 mt-4">
            <a href="panel.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-chart-pie w-5"></i> Resumen</a>
            <a href="admin_equipos.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-shield-halved w-5"></i> Equipos</a>
            <a href="admin_jugadores.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-users w-5"></i> Jugadores</a>
            <a href="admin_partidos.php" class="flex items-center gap-3 text-emerald-400 bg-white/10 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-calendar-days w-5"></i> Partidos / Jornadas</a>
        </nav>
        <div class="p-6 border-t border-indigo-900/50">
            <a href="logout.php" class="flex items-center justify-center gap-2 text-xs font-bold text-red-400 hover:text-red-300 hover:bg-red-400/10 py-3 rounded-xl transition uppercase tracking-wider"><i class="fa-solid fa-power-off"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-10">
            <h1 class="text-3xl font-black text-indigo-900">Gestión de Partidos</h1>
            <p class="text-sm text-slate-500 font-medium">Programa las jornadas y registra los marcadores.</p>
        </header>

        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100 mb-10">
            <h3 class="font-sport font-black text-xl text-indigo-900 uppercase italic mb-6">Programar Nuevo Partido</h3>
            <form action="procesar_partido.php" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-6 items-end">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jornada</label>
                    <input type="number" name="jornada" required min="1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Equipo Local</label>
                    <select name="equipo_local_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700">
                        <option value="" disabled selected>Selecciona Local</option>
                        <?php foreach($equipos as $eq): ?> <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option> <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Equipo Visitante</label>
                    <select name="equipo_visitante_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700">
                        <option value="" disabled selected>Selecciona Visitante</option>
                        <?php foreach($equipos as $eq): ?> <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option> <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Fecha y Hora</label>
                    <input type="datetime-local" name="fecha" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700">
                </div>
                <div class="md:col-span-4 flex justify-end mt-2">
                    <button type="submit" class="bg-indigo-900 text-white font-black px-8 py-3 rounded-xl hover:bg-indigo-800 transition uppercase tracking-widest text-xs shadow-lg shadow-indigo-900/30">
                        <i class="fa-solid fa-plus mr-2"></i> Crear Partido
                    </button>
                </div>
            </form>
        </div>

        <h3 class="font-sport font-black text-2xl text-indigo-900 uppercase italic mb-6">Calendario Oficial</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <?php foreach($partidos as $p): ?>
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between">
                <div class="flex justify-between items-center mb-6 border-b border-slate-100 pb-3">
                    <span class="text-[10px] bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-black uppercase tracking-widest border border-indigo-100">Jornada <?php echo $p['jornada']; ?></span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"><i class="fa-regular fa-clock"></i> <?php echo date('d/m/Y h:i A', strtotime($p['fecha'])); ?></span>
                </div>
                
                <div class="flex justify-between items-center px-4">
                    <div class="flex flex-col items-center gap-2 w-1/3 text-center">
                        <?php if($p['local_logo']): ?><img src="<?php echo $p['local_logo']; ?>" class="w-12 h-12 rounded-full border border-slate-200"><?php else: ?><div class="w-12 h-12 bg-slate-100 rounded-full"></div><?php endif; ?>
                        <span class="font-bold text-xs text-indigo-900 uppercase"><?php echo $p['local_nombre']; ?></span>
                    </div>
                    
                    <div class="w-1/3 flex flex-col items-center">
                        <span class="text-3xl font-sport font-black text-slate-800 tracking-widest"><?php echo $p['goles_local']; ?> - <?php echo $p['goles_visitante']; ?></span>
                        <span class="text-[9px] font-bold text-amber-500 uppercase tracking-widest mt-1"><?php echo $p['estado']; ?></span>
                    </div>

                    <div class="flex flex-col items-center gap-2 w-1/3 text-center">
                        <?php if($p['visita_logo']): ?><img src="<?php echo $p['visita_logo']; ?>" class="w-12 h-12 rounded-full border border-slate-200"><?php else: ?><div class="w-12 h-12 bg-slate-100 rounded-full"></div><?php endif; ?>
                        <span class="font-bold text-xs text-indigo-900 uppercase"><?php echo $p['visita_nombre']; ?></span>
                    </div>
                </div>

                <div class="mt-6 flex justify-center gap-3">
                    <button class="text-[10px] bg-slate-50 border border-slate-200 text-slate-500 font-bold uppercase tracking-widest px-4 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition"><i class="fa-solid fa-pen"></i> Resultado</button>
                    <a href="eliminar_partido.php?id=<?php echo $p['id']; ?>" onclick="return confirm('¿Eliminar partido?');" class="text-[10px] bg-slate-50 border border-slate-200 text-slate-500 font-bold uppercase tracking-widest px-4 py-2 rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition"><i class="fa-solid fa-trash"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </main>
</body>
</html>