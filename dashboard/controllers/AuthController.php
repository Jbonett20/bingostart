<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . getBaseUrl());
            exit();
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($usuario) || empty($password)) {
            $_SESSION['error'] = 'Todos los campos son obligatorios';
            header('Location: ' . getBaseUrl());
            exit();
        }

        $result = $this->usuarioModel->login($usuario, $password);

        if ($result['success']) {
            // Login exitoso - redirigir al dashboard
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        } else {
            $_SESSION['error'] = $result['message'];
            header('Location: ' . getBaseUrl());
            exit();
        }
    }

    public function logout() {
        logout();
        $_SESSION['success'] = 'Sesión cerrada correctamente';
        header('Location: ' . getBaseUrl());
        exit();
    }

    public function dashboard() {
        requireAdmin();
        
        $usuario = getUsuarioSesion();
        
        require_once __DIR__ . '/../config/database.php';
        $db = Database::getInstance();
        
        // Bingos activos (estado 1)
        $bingos_activos = $db->fetch(
            "SELECT COUNT(*) as total FROM bingos WHERE estado = 1"
        )['total'];
        
        // Bingos en proceso (estado 2)
        $bingos_proceso = $db->fetch(
            "SELECT COUNT(*) as total FROM bingos WHERE estado = 2"
        )['total'];
        
        // Bingos finalizados hoy - usando ventas (fecha de creación)
        $bingos_finalizados_hoy = $db->fetch(
            "SELECT COUNT(*) as total FROM ventas 
             WHERE DATE(created_at) = CURDATE()"
        )['total'];
        
        // Ganancia de hoy - desde tabla ventas
        $ganancia_hoy = $db->fetch(
            "SELECT COALESCE(SUM(ganancia), 0) as total FROM ventas 
             WHERE DATE(created_at) = CURDATE()"
        )['total'];

        // Últimos bingos creados
        $ultimos_bingos = $db->fetchAll(
            "SELECT b.*, tb.nombre_tipo, u.nombre as creador_nombre, u.apellido as creador_apellido
             FROM bingos b
             INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo
             LEFT JOIN usuarios u ON b.id_usuario_creador = u.id_usuario
             ORDER BY b.created_at DESC
             LIMIT 10"
        );

        include __DIR__ . '/../views/dashboard.php';
    }
}
