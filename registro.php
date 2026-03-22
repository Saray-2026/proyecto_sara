<?php
session_start();
require_once 'conexion.php';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    // Validar contraseña: mínimo 8, una mayúscula y un carácter especial
    $password_valida = preg_match('/^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/', $password);
    
    if (!$password_valida) {
        $error = "La contraseña debe tener mínimo 8 caracteres, una mayúscula y un carácter especial";
    } elseif ($password != $confirmar_password) {
        $error = "Las contraseñas no coinciden";
    } else {
        try {
            // Verificar si el email ya existe
            $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Este correo electrónico ya está registrado";
            } else {
                // Encriptar contraseña
                $password_encriptada = password_hash($password, PASSWORD_DEFAULT);
                
                // Insertar usuario
                $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, email, telefono, password) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $apellido, $email, $telefono, $password_encriptada]);
                
                $exito = "Registro exitoso. Ahora puedes iniciar sesión.";
                
                // Limpiar campos
                $nombre = $apellido = $email = $telefono = '';
            }
        } catch(PDOException $e) {
            $error = "Error al registrar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Proyecto Sara</title>
</head>
<body>
    <h2>Registro de Usuario</h2>
    
    <?php if($error): ?>
        <div style="color: red; border: 1px solid red; padding: 10px; margin: 10px 0;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if($exito): ?>
        <div style="color: green; border: 1px solid green; padding: 10px; margin: 10px 0;">
            <?php echo $exito; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="<?php echo isset($nombre) ? $nombre : ''; ?>" required>
        </div>
        <br>
        <div>
            <label>Apellido:</label><br>
            <input type="text" name="apellido" value="<?php echo isset($apellido) ? $apellido : ''; ?>" required>
        </div>
        <br>
        <div>
            <label>Correo Electrónico:</label><br>
            <input type="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
        </div>
        <br>
        <div>
            <label>Teléfono:</label><br>
            <input type="tel" name="telefono" value="<?php echo isset($telefono) ? $telefono : ''; ?>">
        </div>
        <br>
        <div>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required>
            <small>Mínimo 8 caracteres, una mayúscula y un carácter especial</small>
        </div>
        <br>
        <div>
            <label>Confirmar Contraseña:</label><br>
            <input type="password" name="confirmar_password" required>
        </div>
        <br>
        <div>
            <button type="submit">Registrarse</button>
        </div>
    </form>
    <br>
    <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
</body>
</html>