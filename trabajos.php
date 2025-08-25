<?php
// empleador/trabajos.php
session_start();
require_once '../config/conexion.php';

requireEmployer();

$database = new Database();
$db = $database->getConnection();

// Manejar eliminación
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_query = "DELETE FROM trabajos WHERE id = :id AND empleador_id = :empleador_id";
    $delete_stmt = $db->prepare($delete_query);
    $delete_stmt->bindParam(':id', $_GET['delete']);
    $delete_stmt->bindParam(':empleador_id', $_SESSION['user_id']);
    
    if ($delete_stmt->execute()) {
        $success = "Trabajo eliminado exitosamente";
    } else {
        $error = "Error al eliminar el trabajo";
    }
}

// Manejar activar/desactivar
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $toggle_query = "UPDATE trabajos SET activo = NOT activo WHERE id = :id AND empleador_id = :empleador_id";
    $toggle_stmt = $db->prepare($toggle_query);
    $toggle_stmt->bindParam(':id', $_GET['toggle']);
    $toggle_stmt->bindParam(':empleador_id', $_SESSION['user_id']);
    
    if ($toggle_stmt->execute()) {
        $success = "Estado del trabajo actualizado";
    }
}

// Filtros
$categoria_filter = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;
$estado_filter = isset($_GET['estado']) ? $_GET['estado'] : 'todos';
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';

// Construir query con filtros
$where_conditions = ["t.empleador_id = :empleador_id"];
$params = [':empleador_id' => $_SESSION['user_id']];

if ($categoria_filter > 0) {
    $where_conditions[] = "t.categoria_id = :categoria_id";
    $params[':categoria_id'] = $categoria_filter;
}

if ($estado_filter !== 'todos') {
    if ($estado_filter === 'activos') {
        $where_conditions[] = "t.activo = 1";
    } elseif ($estado_filter === 'inactivos') {
        $where_conditions[] = "t.activo = 0";
    } elseif ($estado_filter === 'ocupados') {
        $where_conditions[] = "t.ocupado = 1";
    }
}

if (!empty($search)) {
    $where_conditions[] = "(t.titulo LIKE :search OR t.descripcion LIKE :search OR t.ubicacion LIKE :search)";
    $params[':search'] = "%$search%";
}

$where_clause = implode(' AND ', $where_conditions);

// Obtener trabajos
$jobs_query = "SELECT t.*, c.nombre as categoria_nombre,
    (SELECT COUNT(*) FROM postulaciones WHERE trabajo_id = t.id) as total_postulaciones,
    (SELECT COUNT(*) FROM postulaciones WHERE trabajo_id = t.id AND estado = 'pendiente') as postulaciones_pendientes
FROM trabajos t
JOIN categorias c ON t.categoria_id = c.id
WHERE $where_clause
ORDER BY t.fecha_publicacion DESC";

$jobs_stmt = $db->prepare($jobs_query);
foreach ($params as $key => $value) {
    $jobs_stmt->bindValue($key, $value);
}
$jobs_stmt->execute();
$jobs = $jobs_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener categorías para el filtro
$categories_query = "SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre";
$categories_stmt = $db->prepare($categories_query);
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Trabajos | TrabajAR Joven</title>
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
                <li><a href="trabajos.php" class="active">💼 Mis Trabajos</a></li>
                <li><a href="crear_trabajo.php">➕ Crear Trabajo</a></li>
                <li><a href="postulaciones.php">👥 Postulaciones</a></li>
                <li><a href="mensajes.php">💬 Mensajes</a></li>
                <li><a href="perfil.php">⚙️ Mi Perfil</a></li>
                <li><a href="../auth/logout.php">🚪 Cerrar Sesión</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <header class="content-header">
                <h1>Mis Trabajos (<?php echo count($jobs); ?>)</h1>
                <div class="header-actions">
                    <a href="crear_trabajo.php" class="btn btn-primary">+ Crear Trabajo</a>
                </div>
            </header>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Filtros -->
            <div class="filters-container">
                <form method="GET" class="filters-form">
                    <div class="filter-group">
                        <input type="text" name="search" placeholder="Buscar trabajos..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div class="filter-group">
                        <select name="categoria">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo $categoria_filter == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <select name="estado">
                            <option value="todos" <?php echo $estado_filter == 'todos' ? 'selected' : ''; ?>>Todos</option>
                            <option value="activos" <?php echo $estado_filter == 'activos' ? 'selected' : ''; ?>>Activos</option>
                            <option value="inactivos" <?php echo $estado_filter == 'inactivos' ? 'selected' : ''; ?>>Inactivos</option>
                            <option value="ocupados" <?php echo $estado_filter == 'ocupados' ? 'selected' : ''; ?>>Ocupados</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-secondary">Filtrar</button>
                    <a href="trabajos.php" class="btn btn-outline">Limpiar</a>
                </form>
            </div>

            <!-- Lista de Trabajos -->
            <div class="jobs-container">
                <?php if (empty($jobs)): ?>
                    <div class="no-data">
                        <h3>No tienes trabajos publicados</h3>
                        <p>Comienza creando tu primer trabajo para encontrar candidatos.</p>
                        <a href="crear_trabajo.php" class="btn btn-primary">Crear Primer Trabajo</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($jobs as $job): ?>
                        <div class="job-card">
                            <div class="job-header">
                                <div class="job-title-section">
                                    <h3><?php echo htmlspecialchars($job['titulo']); ?></h3>
                                    <div class="job-badges">
                                        <span class="badge badge-category"><?php echo htmlspecialchars($job['categoria_nombre']); ?></span>
                                        <span class="badge badge-<?php echo $job['activo'] ? 'success' : 'danger'; ?>">
                                            <?php echo $job['activo'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                        <?php if ($job['ocupado']): ?>
                                            <span class="badge badge-warning">Ocupado</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="job-actions">
                                    <div class="dropdown">
                                        <button class="dropdown-toggle">⋮</button>
                                        <div class="dropdown-menu">
                                            <a href="ver_trabajo.php?id=<?php echo $job['id']; ?>">👁️ Ver</a>
                                            <a href="editar_trabajo.php?id=<?php echo $job['id']; ?>">✏️ Editar</a>
                                            <a href="?toggle=<?php echo $job['id']; ?>">
                                                <?php echo $job['activo'] ? '⏸️ Desactivar' : '▶️ Activar'; ?>
                                            </a>
                                            <a href="?delete=<?php echo $job['id']; ?>" 
                                               onclick="return confirm('¿Estás seguro de eliminar este trabajo?')" 
                                               class="delete-action">🗑️ Eliminar</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="job-content">
                                <p class="job-location">📍 <?php echo htmlspecialchars($job['ubicacion']); ?></p>
                                <p class="job-description"><?php echo htmlspecialchars(substr($job['descripcion'], 0, 150)); ?>
                                    <?php if (strlen($job['descripcion']) > 150) echo '...'; ?>
                                </p>
                                <div class="job-details">
                                    <span class="job-salary">💰 <?php echo formatSalary($job['salario'], $job['tipo_salario']); ?></span>
                                    <span class="job-type">⏰ <?php echo ucfirst(str_replace('_', ' ', $job['tipo_trabajo'])); ?></span>
                                    <?php if ($job['horario']): ?>
                                        <span class="job-schedule">🕐 <?php echo htmlspecialchars($job['horario']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="job-footer">
                                <div class="job-stats">
                                    <span class="stat">👥 <?php echo $job['total_postulaciones']; ?> postulaciones</span>
                                    <?php if ($job['postulaciones_pendientes'] > 0): ?>
                                        <span class="stat pending">⏳ <?php echo $job['postulaciones_pendientes']; ?> pendientes</span>
                                    <?php endif; ?>
                                    <span class="stat">📅 <?php echo timeAgo($job['fecha_publicacion']); ?></span>
                                </div>
                                <div class="job-quick-actions">
                                    <?php if ($job['postulaciones_pendientes'] > 0): ?>
                                        <a href="postulaciones.php?trabajo_id=<?php echo $job['id']; ?>" 
                                           class="btn btn-small btn-primary">Ver Postulaciones</a>
                                    <?php endif; ?>
                                    <a href="ver_trabajo.php?id=<?php echo $job['id']; ?>" 
                                       class="btn btn-small btn-secondary">Ver Detalles</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Dropdown functionality
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const dropdown = this.parentElement;
                const menu = dropdown.querySelector('.dropdown-menu');
                
                // Close other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                    if (otherMenu !== menu) {
                        otherMenu.style.display = 'none';
                    }
                });
                
                // Toggle current dropdown
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });
    </script>
</body>
</html>