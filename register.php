<?php
// auth/register.php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitize_input($_POST['nombre']);
    $email = sanitize_input($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tipo_usuario = sanitize_input($_POST['tipo_usuario']);
    $telefono = sanitize_input($_POST['telefono']);
    $edad = intval($_POST['edad']);
    $zona = sanitize_input($_POST['zona']);
    $descripcion = sanitize_input($_POST['descripcion']);
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Verificar si el email ya existe
    $check_query = "SELECT id FROM usuarios WHERE email = :email";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':email', $email);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        $error = "El email ya está registrado";
    } else {
        $query = "INSERT INTO usuarios (nombre, email, password, tipo_usuario, telefono, edad, zona, descripcion) 
                  VALUES (:nombre, :email, :password, :tipo_usuario, :telefono, :edad, :zona, :descripcion)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':tipo_usuario', $tipo_usuario);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':edad', $edad);
        $stmt->bindParam(':zona', $zona);
        $stmt->bindParam(':descripcion', $descripcion);
        
        if ($stmt->execute()) {
            $success = "Usuario registrado exitosamente. Ahora puedes iniciar sesión.";
        } else {
            $error = "Error al registrar usuario";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - TrabajAR Joven</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-form register-form">
            <h2>Crear Cuenta</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="tipo_usuario">Tipo de Usuario:</label>
                    <select id="tipo_usuario" name="tipo_usuario" required onchange="toggleFields()">
                        <option value="">Seleccionar...</option>
                        <option value="empleado">Busco Trabajo</option>
                        <option value="empleador">Ofrezco Trabajo</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="tel" id="telefono" name="telefono">
                </div>
                
                <div class="form-group" id="edad-group">
                    <label for="edad">Edad:</label>
                    <input type="number" id="edad" name="edad" min="16" max="99">
                </div>
                
                <div class="form-group">
                    <label for="zona">Zona:</label>
                    <input type="text" id="zona" name="zona" placeholder="Ej: Centro - San Clemente">
                </div>
                
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="3" placeholder="Cuéntanos sobre ti..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Registrarse</button>
            </form>
            
            <p class="auth-link">
                ¿Ya tienes cuenta? <a href="login.php">Iniciar Sesión</a>
            </p>
            <p class="auth-link">
                <a href="../index.php">Volver al inicio</a>
            </p>
        </div>
    </div>

    <script>
        function toggleFields() {
            const tipoUsuario = document.getElementById('tipo_usuario').value;
            const edadGroup = document.getElementById('edad-group');
            const edadInput = document.getElementById('edad');
            
            if (tipoUsuario === 'empleado') {
                edadGroup.style.display = 'block';
                edadInput.required = true;
            } else if (tipoUsuario === 'empleador') {
                edadGroup.style.display = 'none';
                edadInput.required = false;
                edadInput.value = '';
            }
        }
    </script>
</body>
</html>