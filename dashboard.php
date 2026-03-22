<?php
session_start();

// Verificar si el usuario está logueado
if(!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido - Proyecto Sara</title>
</head>
<body>
    <div style="border: 1px solid #ccc; padding: 20px; margin: 20px;">
        <h1>Bienvenido</h1>
        
        <div style="padding: 15px; margin: 20px 0;">
            <p><strong>¡Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</strong> Iniciaste sesión correctamente.</p>
            <p>Email: <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
            <p>Nombre completo: <?php echo htmlspecialchars($_SESSION['usuario_nombre'] . ' ' . $_SESSION['usuario_apellido']); ?></p>
        </div>
        
        <div>
            <a href="index.php"><button>Volver al Inicio</button></a>
            <a href="cerrar.php"><button>Cerrar Sesión</button></a>
        </div>
    </div>
</body>
</html>