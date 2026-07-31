<?php
// config_sistema.php
require_once 'conexion.php';

// Obtener configuración global
try {
    $stmt_conf = $pdo->query("SELECT * FROM configuracion_liga WHERE id = 1");
    $global_config = $stmt_conf->fetch(PDO::FETCH_ASSOC);
    
    // Definir constantes globales para usar en todo el sistema
    define('FASE_ACTUAL', $global_config['fase_actual']); // 'regular' o 'playoffs'
} catch (PDOException $e) {
    // Fallback si no hay tabla de config
    define('FASE_ACTUAL', 'regular');
}
?>