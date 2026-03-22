<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - Proyecto Sara</title>
</head>
<body>
    <div style="border: 1px solid #ccc; padding: 20px; margin: 20px;">
        <h1>Bienvenido a Proyecto Sara</h1>
        
        <?php if(isset($_SESSION['usuario_id'])): ?>
            <div style="padding: 15px; margin: 20px 0;">
                <p>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></p>
            </div>
            <div>
                <a href="dashboard.php"><button>Ir al Panel</button></a>
                <a href="cerrar.php"><button>Cerrar Sesión</button></a>
            </div>
        <?php else: ?>
            <div style="padding: 15px; margin: 20px 0;">
                <p>Por favor, inicia sesión o regístrate para acceder al sistema.</p>
            </div>
            <div>
                <a href="login.php"><button>Iniciar Sesión</button></a>
                <a href="registro.php"><button>Registrarse</button></a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>