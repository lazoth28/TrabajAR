<?php
// empleador/dashboard.php
session_start();
require_once '../config/database.php';

requireEmployer();

$database = new Database();
$db = $database->getConnection();

// Obtener estadísticas del empleador
$stats_query = "SELECT 
    COUNT(*) as total_trabajos,
    COUNT(CASE WHEN activo = 1 THEN 1 END) as trabajos_activos,
    COUNT(CASE WHEN ocupado = 1 THEN 1 END) as trabajos_ocupados
FROM trabajos WHERE empleador_id = :empleador_id";
$stats_stmt = $db->prepare($stats_query);
$stats_stmt->bindParam(':empleador_id', $_SESSION['user_id']);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Obtener trabajos recientes
$jobs_query = "SELECT t.*, c.nombre as categoria_nombre,
    (SELECT COUNT(*) FROM postulaciones WHERE trabajo_id = t.id) as total_postulaciones
FROM trabajos t
JOIN categorias c ON t.categoria_id = c.id
WHERE t.empleador_id = :empleador_id
ORDER BY t.fecha_publicacion DESC
LIMIT 5";
$jobs_stmt = $db->prepare($jobs_query);
$jobs_stmt->bindParam(':empleador_id', $_SESSION['user_id']);
$jobs_stmt->execute();
$recent_jobs = $jobs_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener postulaciones recientes
$applications_query = "SELECT p.*, t.titulo, u.nombre as empleado_nombre, u.telefono
FROM postulaciones p
JOIN trabajos t ON p.trabajo_id = t.id
JOIN usuarios u ON p.empleado_id = u.id
WHERE t.empleador_id = :empleador_id AND p.estado = 'pendiente'
ORDER BY p.fecha_postulacion DESC
LIMIT 10";
$applications_stmt = $db->prepare($applications_query);
$applications_stmt->bindParam(':empleador_id', $_SESSION['user_id']);
$applications_stmt->execute();
$recent_applications = $applications_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Empleador | TrabajAR Joven</title>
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
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="trabajos.php">💼 Mis Trabajos</a></li>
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
                <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?></h1>
                <div class="header-actions">
                    <a href="crear_trabajo.php" class="btn btn-primary">+ Crear Trabajo</a>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">💼</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_trabajos']; ?></h3>
                        <p>Total Trabajos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🟢</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['trabajos_activos']; ?></h3>
                        <p>Trabajos Activos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['trabajos_ocupados']; ?></h3>
                        <p>Trabajos Ocupados</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?php echo count($recent_applications); ?></h3>
                        <p>Postulaciones Pendientes</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <!-- Trabajos Recientes -->
                <div class="dashboard-section">
                    <h2>Trabajos Recientes</h2>
                    <div class="jobs-list">
                        <?php foreach ($recent_jobs as $job): ?>
                            <div class="job-item">
                                <div class="job-header">
                                    <h4><?php echo htmlspecialchars($job['titulo']); ?></h4>
                                    <span class="job-status <?php echo $job['activo'] ? 'active' : 'inactive'; ?>">
                                        <?php echo $job['activo'] ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </div>
                                <p><?php echo htmlspecialchars($job['ubicacion']); ?></p>
                                <p>Categoría: <?php echo htmlspecialchars($job['categoria_nombre']); ?></p>
                                <p>Salario: <?php echo formatSalary($job['salario'], $job['tipo_salario']); ?></p>
                                <div class="job-stats">
                                    <span>👥 <?php echo $job['total_postulaciones']; ?> postulaciones</span>
                                    <span>📅 <?php echo timeAgo($job['fecha_publicacion']); ?></span>
                                </div>
                                <div class="job-actions">
                                    <a href="editar_trabajo.php?id=<?php echo $job['id']; ?>" class="btn btn-small">Editar</a>
                                    <a href="ver_trabajo.php?id=<?php echo $job['id']; ?>" class="btn btn-small btn-secondary">Ver</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="trabajos.php" class="view-all">Ver todos los trabajos →</a>
                </div>

                <!-- Postulaciones Pendientes -->
                <div class="dashboard-section">
                    <h2>Postulaciones Pendientes</h2>
                    <div class="applications-list">
                        <?php foreach ($recent_applications as $application): ?>
                            <div class="application-item">
                                <div class="applicant-info">
                                    <h5><?php echo htmlspecialchars($application['empleado_nombre']); ?></h5>
                                    <p>Para: <?php echo htmlspecialchars($application['titulo']); ?></p>
                                    <p>📞 <?php echo htmlspecialchars($application['telefono']); ?></p>
                                    <small><?php echo timeAgo($application['fecha_postulacion']); ?></small>
                                </div>
                                <div class="application-actions">
                                    <button onclick="updateApplication(<?php echo $application['id']; ?>, 'aceptada')" 
                                            class="btn btn-small btn-success">Aceptar</button>
                                    <button onclick="updateApplication(<?php echo $application['id']; ?>, 'rechazada')" 
                                            class="btn btn-small btn-danger">Rechazar</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($recent_applications) == 0): ?>
                        <p class="no-data">No hay postulaciones pendientes</p>
                    <?php endif; ?>
                    <a href="postulaciones.php" class="view-all">Ver todas las postulaciones →</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateApplication(id, estado) {
            if (confirm('¿Estás seguro de ' + (estado === 'aceptada' ? 'aceptar' : 'rechazar') + ' esta postulación?')) {
                fetch('../api/update_application.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id, estado: estado })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error al actualizar la postulación');
                    }
                });
            }
        }
    </script>
</body>
</html>