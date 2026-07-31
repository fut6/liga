<?php
// super_config.php
session_start();
require_once 'conexion.php';
require_once 'config_sistema.php';

// Proteger ruta y verificar ROL
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_rol'] !== 'super_admin') {
    header("Location: panel.php"); // Regresar al dashboard normal
    exit;
}

$mensaje = '';

// Procesar cambio de fase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_fase'])) {
    $nueva_fase = $_POST['fase'];
    try {
        $stmt = $pdo->prepare("UPDATE configuracion_liga SET fase_actual = ? WHERE id = 1");
        $stmt->execute([$nueva_fase]);
        // Recargar configuración para reflejar cambio inmediatamente en el menú
        require 'config_sistema.php'; 
        $mensaje = 'Fase de la liga actualizada correctamente a: ' . ($nueva_fase === 'regular' ? 'Temporada Regular' : 'Playoffs');
    } catch (PDOException $e) {
        $mensaje = 'Error al actualizar: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <title>Configuración del Sistema - Super Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;700&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>body { font-family: 'Inter', sans-serif; } .font-sport { font-family: 'Chakra Petch', sans-serif; }</style>
</head>
<body class="bg-[#1a163a] text-slate-300 flex h-full overflow-hidden">

    <aside class="w-64 bg-[#1E1B4B] flex flex-col shadow-2xl relative z-20 shrink-0 border-r border-indigo-900/50">
        <div class="p-6 border-t border-indigo-900/50 bg-[#1a163a] mt-auto">
            <a href="logout.php" class="flex items-center justify-center gap-2 text-xs font-bold text-red-400 hover:text-red-300 hover:bg-red-400/10 py-3 rounded-xl transition uppercase tracking-wider">
                <i class="fa-solid fa-power-off"></i> Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 p-6 lg:p-10 overflow-y-auto h-full">
        <header class="mb-10 border-b border-indigo-900/50 pb-6">
            <h1 class="text-3xl font-black text-white"><i class="fa-solid fa-gear text-red-400 mr-2"></i> Configuración Maestra</h1>
            <p class="text-sm text-slate-500 font-medium">Control crítico del estado de la liga.</p>
        </header>

        <?php if ($mensaje): ?>
            <div class="mb-6 p-4 rounded-xl bg-emerald-950/50 border border-emerald-800 text-emerald-300 text-sm font-bold flex gap-3 items-center">
                <i class="fa-solid fa-circle-check"></i> <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <div class="max-w-xl bg-[#1E1B4B] p-8 rounded-3xl shadow-xl border border-indigo-900/50">
            <h3 class="font-sport font-black text-xl text-white uppercase italic mb-2">Switch de Fase de Liga</h3>
            <p class="text-slate-400 text-sm mb-8">Selecciona la fase activa. Esto afecta drásticamente qué módulos son visibles en este panel y qué información se muestra en el sitio web público (Tabla General vs Llaves de Playoffs).</p>
            
            <form action="" method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <label class="relative cursor-pointer group">
                        <input type="radio" name="fase" value="regular" class="sr-only peer" <?php echo FASE_ACTUAL === 'regular' ? 'checked' : ''; ?>>
                        <div class="bg-[#1a163a] border-2 border-indigo-900 rounded-2xl p-6 flex flex-col items-center gap-3 text-center transition peer-checked:border-emerald-500 peer-checked:bg-emerald-950/30 group-hover:border-indigo-700">
                            <i class="fa-solid fa-calendar-days text-4xl text-slate-600 peer-checked:text-emerald-400 group-hover:text-slate-400"></i>
                            <span class="font-black text-xs uppercase text-white tracking-widest">Fase Regular</span>
                            <span class="text-[10px] text-slate-500 leading-tight">Muestra Tabla General y Goleo</span>
                        </div>
                        <i class="fa-solid fa-circle-check absolute top-4 right-4 text-emerald-400 opacity-0 peer-checked:opacity-100 transition"></i>
                    </label>

                    <label class="relative cursor-pointer group">
                        <input type="radio" name="fase" value="playoffs" class="sr-only peer" <?php echo FASE_ACTUAL === 'playoffs' ? 'checked' : ''; ?>>
                        <div class="bg-[#1a163a] border-2 border-indigo-900 rounded-2xl p-6 flex flex-col items-center gap-3 text-center transition peer-checked:border-red-500 peer-checked:bg-red-950/30 group-hover:border-indigo-700">
                            <i class="fa-solid fa-trophy text-4xl text-slate-600 peer-checked:text-red-400 group-hover:text-slate-400"></i>
                            <span class="font-black text-xs uppercase text-white tracking-widest">Playoffs</span>
                            <span class="text-[10px] text-slate-500 leading-tight">Muestra Llaves de Eliminación</span>
                        </div>
                        <i class="fa-solid fa-circle-check absolute top-4 right-4 text-red-400 opacity-0 peer-checked:opacity-100 transition"></i>
                    </label>
                </div>

                <button type="submit" name="cambiar_fase" class="w-full bg-red-600 text-white font-black py-4 rounded-xl hover:bg-red-500 transition uppercase tracking-widest text-xs mt-4 shadow-lg shadow-red-950/50 flex items-center justify-center gap-3">
                    <i class="fa-solid fa-power-off"></i> Aplicar Cambio de Fase Critico
                </button>
            </form>
        </div>
    </main>
</body>
</html>