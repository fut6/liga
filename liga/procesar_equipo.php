<?php
session_start();
require 'conexion.php';

// Verificamos que el usuario sea administrador y que la petición sea POST
if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit;
}

$nombre = $_POST['nombre'];
$ruta_logo = '';

// Lógica para subir la imagen del logo
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
    // Definimos la carpeta donde se guardará (asegúrate de que esta carpeta exista en tu proyecto)
    $directorio_destino = 'assets/images/';
    
    // Si la carpeta no existe, la crea automáticamente
    if (!is_dir($directorio_destino)) {
        mkdir($directorio_destino, 0777, true);
    }

    // Generamos un nombre único para evitar que se sobreescriban fotos con el mismo nombre
    $nombre_archivo = time() . '_' . basename($_FILES['logo']['name']);
    $ruta_completa = $directorio_destino . $nombre_archivo;

    // Movemos el archivo temporal al destino final
    if (move_uploaded_file($_FILES['logo']['tmp_name'], $ruta_completa)) {
        $ruta_logo = $ruta_completa;
    }
}

// Preparamos la consulta SQL para insertar el equipo
$sql = "INSERT INTO equipos (nombre, logo) VALUES (:nombre, :logo)";
$stmt = $pdo->prepare($sql);

try {
    // Ejecutamos la consulta
    $stmt->execute([
        ':nombre' => $nombre,
        ':logo' => $ruta_logo
    ]);
    
    // Si todo sale bien, lo regresamos al panel de equipos
    header("Location: admin_equipos.php");
    exit;
} catch (PDOException $e) {
    die("Error al guardar el equipo: " . $e->getMessage());
}
?>