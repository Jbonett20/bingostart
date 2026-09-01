<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

// Cargar variables de entorno si existe el archivo
if (file_exists(__DIR__ . '/../../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->load();
}

// Configurar sesión
if (session_status() === PHP_SESSION_NONE) {
    // La sesión no debe expirar; solo se cierra con logout
    ini_set('session.gc_maxlifetime', 60 * 60 * 24 * 365);
    session_set_cookie_params([
        'lifetime' => $session_lifetime ?? 60 * 60 * 24 * 365, // 1 año
        'path' => '/',
        'httponly' => true
    ]);
    session_start();
}

// Obtener URL base (sin slash al final)
function getBaseUrl() {
    $url = $_ENV['APP_URL'] ?? 'http://localhost/bingostart/dashboard';
    return rtrim($url, '/');
}

// Obtener ruta de assets
function asset($path) {
    return getBaseUrl() . '/' . ltrim($path, '/');
}

function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

function isAdmin() {
    if (!isLoggedIn()) return false;
    $rol = $_SESSION['usuario_rol'];
    return ($rol == 1 || $rol == 2);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl());
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . getBaseUrl() . '?action=sin_permiso');
        exit();
    }
}

function getUsuarioSesion() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['usuario_id'],
        'nombre' => $_SESSION['usuario_nombre'],
        'apellido' => $_SESSION['usuario_apellido'],
        'usuario' => $_SESSION['usuario_user'],
        'rol' => $_SESSION['usuario_rol'],
        'rol_nombre' => $_SESSION['usuario_rol_nombre']
    ];
}

function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
