<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit;
}

$nombre = $_POST['nombre'];
$equipo_id = $_POST['equipo_id'];
$ruta_foto = '';

if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    $directorio_destino = 'assets/images/jugadores/';
    if (!is_dir($directorio_destino)) { mkdir($directorio_destino, 0777, true); }
    
    $nombre_archivo = time() . '_' . basename($_FILES['foto']['name']);
    $ruta_completa = $directorio_destino . $nombre_archivo;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_completa)) {
        $ruta_foto = $ruta_completa;
    }
}

$sql = "INSERT INTO jugadores (nombre, equipo_id, foto) VALUES (:nombre, :equipo_id, :foto)";
$stmt = $pdo->prepare($sql);
$stmt->execute([':nombre' => $nombre, ':equipo_id' => $equipo_id, ':foto' => $ruta_foto]);

header("Location: admin_jugadores.php");
exit;
?>