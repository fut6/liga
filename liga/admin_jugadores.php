<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Obtener la lista de equipos para el menú desplegable (Select)
$stmt_equipos = $pdo->query("SELECT id, nombre FROM equipos ORDER BY nombre ASC");
$equipos = $stmt_equipos->fetchAll();

// Obtener la lista de jugadores con el nombre de su equipo
$sql_jugadores = "SELECT j.*, e.nombre AS nombre_equipo 
                  FROM jugadores j 
                  LEFT JOIN equipos e ON j.equipo_id = e.id 
                  ORDER BY j.id DESC";
$stmt_jugadores = $pdo->query($sql_jugadores);
$jugadores = $stmt_jugadores->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugadores - Admin Liga SSA</title>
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
            <a href="admin_jugadores.php" class="flex items-center gap-3 text-emerald-400 bg-white/10 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-users w-5"></i> Jugadores</a>
            <a href="admin_partidos.php" class="flex items-center gap-3 text-slate-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl font-bold text-sm transition"><i class="fa-solid fa-calendar-days w-5"></i> Partidos / Jornadas</a>
        </nav>
        <div class="p-6 border-t border-indigo-900/50">
            <a href="logout.php" class="flex items-center justify-center gap-2 text-xs font-bold text-red-400 hover:text-red-300 hover:bg-red-400/10 py-3 rounded-xl transition uppercase tracking-wider"><i class="fa-solid fa-power-off"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="mb-10">
            <h1 class="text-3xl font-black text-indigo-900">Gestión de Jugadores</h1>
            <p class="text-sm text-slate-500 font-medium">Inscribe a los jugadores en sus respectivos equipos.</p>
        </header>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            
            <div class="xl:col-span-1">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 sticky top-8">
                    <h3 class="font-sport font-black text-xl text-indigo-900 uppercase italic mb-6">Inscribir Jugador</h3>
                    
                    <form action="procesar_jugador.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nombre Completo</label>
                            <input type="text" name="nombre" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700" placeholder="Ej. Edgar Chevalier">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Equipo</label>
                            <select name="equipo_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 font-bold text-sm text-slate-700">
                                <option value="" disabled selected>Selecciona un equipo</option>
                                <?php foreach($equipos as $eq): ?>
                                    <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Foto (Opcional)</label>
                            <input type="file" name="foto" accept="image/*" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 cursor-pointer">
                        </div>
                        <button type="submit" class="w-full bg-emerald-500 text-indigo-950 font-black py-3 rounded-xl hover:bg-emerald-400 transition uppercase tracking-widest text-xs shadow-lg shadow-emerald-500/30 mt-4">
                            Guardar Jugador
                        </button>
                    </form>
                </div>
            </div>

            <div class="xl:col-span-2">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 border-b border-slate-100 text-xs uppercase tracking-widest text-slate-400 font-bold">
                            <tr>
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">Nombre</th>
                                <th class="px-6 py-4">Equipo</th>
                                <th class="px-6 py-4 text-center">Goles</th>
                                <th class="px-6 py-4 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-slate-700">
                            <?php if(count($jugadores) > 0): ?>
                                <?php foreach($jugadores as $jugador): ?>
                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                    <td class="px-6 py-4">
                                        <?php if($jugador['foto']): ?>
                                            <img src="<?php echo $jugador['foto']; ?>" class="w-10 h-10 rounded-full border border-slate-200 object-cover">
                                        <?php else: ?>
                                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400"><i class="fa-solid fa-user"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-indigo-900"><?php echo $jugador['nombre']; ?></td>
                                    <td class="px-6 py-4 text-slate-500">
                                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border border-indigo-100">
                                            <?php echo $jugador['nombre_equipo'] ?: 'Sin Equipo'; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center font-black text-emerald-500 text-lg"><?php echo $jugador['goles']; ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="eliminar_jugador.php?id=<?php echo $jugador['id']; ?>" class="text-red-400 hover:text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition" onclick="return confirm('¿Eliminar jugador?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No hay jugadores registrados todavía.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</body>
</html>