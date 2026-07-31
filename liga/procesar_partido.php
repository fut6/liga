<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php"); exit;
}

$jornada = $_POST['jornada'];
$equipo_local_id = $_POST['equipo_local_id'];
$equipo_visitante_id = $_POST['equipo_visitante_id'];
$fecha = $_POST['fecha'];

$sql = "INSERT INTO partidos (jornada, equipo_local_id, equipo_visitante_id, fecha, estado) VALUES (:jornada, :local, :visitante, :fecha, 'Pendiente')";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':jornada' => $jornada,
    ':local' => $equipo_local_id,
    ':visitante' => $equipo_visitante_id,
    ':fecha' => $fecha
]);

header("Location: admin_partidos.php");
exit;
?>