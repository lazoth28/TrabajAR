<?php
// config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "trabajar_joven";
    private $username = "root"; // Cambiar según tu configuración
    private $password = ""; // Cambiar según tu configuración
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

// Funciones auxiliares
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function getUserType() {
    return isset($_SESSION['tipo_usuario']) ? $_SESSION['tipo_usuario'] : null;
}

function requireEmployer() {
    requireLogin();
    if (getUserType() !== 'empleador') {
        redirect('index.php');
    }
}

function requireEmployee() {
    requireLogin();
    if (getUserType() !== 'empleado') {
        redirect('index.php');
    }
}

function formatSalary($salario, $tipo_salario) {
    $formatted = '$' . number_format($salario, 0, ',', '.');
    switch($tipo_salario) {
        case 'por_hora': return $formatted . '/hora';
        case 'por_dia': return $formatted . '/día';
        case 'por_semana': return $formatted . '/semana';
        case 'por_mes': return $formatted . '/mes';
        case 'por_tarea': return $formatted . '/tarea';
        default: return $formatted;
    }
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'hace ' . $time . ' segundos';
    if ($time < 3600) return 'hace ' . round($time/60) . ' minutos';
    if ($time < 86400) return 'hace ' . round($time/3600) . ' horas';
    if ($time < 2592000) return 'hace ' . round($time/86400) . ' días';
    return date('d/m/Y', strtotime($datetime));
}
?>