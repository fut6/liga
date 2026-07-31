<?php
session_start(); require 'conexion.php';
if (isset($_GET['id']) && isset($_SESSION['admin_id'])) {
    $pdo->prepare("DELETE FROM jugadores WHERE id = ?")->execute([$_GET['id']]);
}
header("Location: admin_jugadores.php");
?>