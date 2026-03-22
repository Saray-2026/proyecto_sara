<?php
session_start();
require_once 'conexion.php';

// Si ya está logueado, redirigir al dashboard
if(isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    try {
        $stmt = $conexion->prepare("SELECT id, nombre, apellido, email, password FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if($stmt->rowCount() == 1) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($password, $usuario['password'])) {
                // Iniciar sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_apellido'] = $usuario['apellido'];
                $_SESSION['usuario_email'] = $usuario['email'];
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "El correo electrónico no está registrado";
        }
    } catch(PDOException $e) {
        $error = "Error al iniciar sesión: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Proyecto Sara</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    
    <?php if($error): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin: 10px 0;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div>
            <label>Correo Electrónico:</label><br>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <div>
            <button type="submit">Iniciar Sesión</button>
        </div>
    </form>
    <br>
    <a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
</body>
</html>