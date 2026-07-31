<?php
// procesar_login.php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Consultamos al usuario en la base de datos
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    // Verificamos que el usuario exista y la contraseña sea correcta
    if ($user && password_verify($password, $user['password'])) {
        
        // GUARDAMOS TODOS LOS DATOS EN LA SESIÓN (Incluyendo el ROL)
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_nombre'] = $user['nombre'];
        $_SESSION['admin_rol'] = $user['rol']; // <-- ESTA LÍNEA ES LA QUE FALTABA
        
        // Redirigimos al panel
        header("Location: panel.php");
        exit;
    } else {
        // Si falla, regresa al login con un error
        header("Location: login.php?error=1");
        exit;
    }
}
?>