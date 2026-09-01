<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

if (file_exists(__DIR__ . '/../../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->load();
}

// Iniciar sesión solo para admin (jugadores)
if (session_status() === PHP_SESSION_NONE) {
    // La sesión no debe expirar; solo se cierra con logout
    ini_set('session.gc_maxlifetime', 60 * 60 * 24 * 365);
    session_set_cookie_params([
        'lifetime' => 60 * 60 * 24 * 365, // 1 año
        'path' => '/',
        'httponly' => true
    ]);
    session_start();
}

function baseUrlAdmin() {
    $url = $_ENV['APP_URL'] ?? 'http://localhost/bingostart/admin';
    $url = str_replace('/dashboard', '/admin', $url);
    return rtrim($url, '/') . '/';
}

function assetAdmin($path) {
    return baseUrlAdmin() . '/' . ltrim($path, '/');
}
