<?php
// empleador/crear_trabajo.php
session_start();
require_once '../config/database.php';

requireEmployer();

$database = new Database();
$db = $database->getConnection();

// Obtener categorías
$categories_query = "SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre";
$categories_stmt = $db->prepare($categories_query);
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = sanitize_input($_POST['titulo']);
    $descripcion = sanitize_input($_POST['descripcion']);
    $categoria_id = intval($_POST['categoria_id']);
    $ubicacion = sanitize_input($_POST['ubicacion']);
    $salario = floatval($_POST['salario']);
    $tipo_salario = sanitize_input($_POST['tipo_salario']);
    $tipo_trabajo = sanitize_input($_POST['tipo_trabajo']);
    $horario = sanitize_input($_POST['horario']);
    $requisitos = sanitize_input($_POST['requisitos']);
    $fecha_vencimiento = $_POST['fecha_vencimiento'];
    
    $query = "INSERT INTO trabajos (empleador_id, categoria_id, titulo, descripcion, ubicacion, salario, tipo_salario, tipo_trabajo, horario, requisitos, fecha_vencimiento) 
              VALUES (:empleador_id, :categoria_id, :titulo, :descripcion, :ubicacion, :salario, :tipo_salario, :tipo_trabajo, :horario, :requisitos, :fecha_vencimiento)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':empleador_id', $_SESSION['user_id']);
    $stmt->bindParam(':categoria_id', $categoria_id);
    $stmt->bindParam(':titulo', $titulo);
    $stmt->bindParam(':descripcion', $descripcion);
    $stmt->bindParam(':ubicacion', $ubicacion);
    $stmt->bindParam(':salario', $salario);
    $stmt->bindParam(':tipo_salario', $tipo_salario);
    $stmt->bindParam(':tipo_trabajo', $tipo_trabajo);
    $stmt->bindParam(':horario', $horario);
    $stmt->bindParam(':requisitos', $requisitos);
    $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
    
    if ($stmt->execute()) {
        $success = "Trabajo creado exitosamente";
        redirect('trabajos.php');
    } else {
        $error = "Error al crear el trabajo";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Trabajo | TrabajAR Joven</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>TrabajAR Joven</h3>
                <p>Empleador</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="trabajos.php">💼 Mis Trabajos</a></li>
                <li><a href="crear_trabajo.php" class="active">➕ Crear Trabajo</a></li>
                <li><a href="postulaciones.php">👥 Postulaciones</a></li>
                <li><a href="mensajes.php">💬 Mensajes</a></li>
                <li><a href="perfil.php">⚙️ Mi Perfil</a></li>
                <li><a href="../auth/logout.php">🚪 Cerrar Sesión</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <header class="content-header">
                <h1>Crear Nuevo Trabajo</h1>
                <div class="header-actions">
                    <a href="trabajos.php" class="btn btn-secondary">← Volver</a>
                </div>
            </header>

            <div class="form-container">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="job-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="titulo">Título del Trabajo *</label>
                            <input type="text" id="titulo" name="titulo" required maxlength="200">
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria_id">Categoría *</label>
                            <select id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccionar categoría...</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción del Trabajo *</label>
                        <textarea id="descripcion" name="descripcion" rows="4" required 
                                  placeholder="Describe las tareas, responsabilidades y lo que buscas en el candidato..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="ubicacion">Ubicación *</label>
                        <input type="text" id="ubicacion" name="ubicacion" required 
                               placeholder="Ej: Barrio Centro - San Clemente">
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="salario">Salario *</label>
                            <input type="number" id="salario" name="salario" required min="0" step="0.01">
                        </div>
                        
                        <div class="form-group">
                            <label for="tipo_salario">Tipo de Salario *</label>
                            <select id="tipo_salario" name="tipo_salario" required>
                                <option value="por_hora">Por Hora</option>
                                <option value="por_dia">Por Día</option>
                                <option value="por_semana">Por Semana</option>
                                <option value="por_mes">Por Mes</option>
                                <option value="por_tarea">Por Tarea</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="tipo_trabajo">Tipo de Trabajo *</label>
                            <select id="tipo_trabajo" name="tipo_trabajo" required>
                                <option value="medio_tiempo">Medio Tiempo</option>
                                <option value="tiempo_completo">Tiempo Completo</option>
                                <option value="por_horas">Por Horas</option>
                                <option value="eventual">Eventual</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="fecha_vencimiento">Fecha de Vencimiento</label>
                            <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" 
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="horario">Horario</label>
                        <input type="text" id="horario" name="horario" 
                               placeholder="Ej: Lunes a Viernes 9:00-17:00">
                    </div>
                    
                    <div class="form-group">
                        <label for="requisitos">Requisitos</label>
                        <textarea id="requisitos" name="requisitos" rows="3" 
                                  placeholder="Experiencia previa, habilidades específicas, edad mínima, etc."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Publicar Trabajo</button>
                        <a href="trabajos.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>