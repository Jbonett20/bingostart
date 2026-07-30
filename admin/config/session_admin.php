<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;

if (file_exists(__DIR__ . '/../../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
    $dotenv->load();
}

// Iniciar sesión solo para admin (jugadores)
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 3600,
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
