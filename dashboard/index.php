<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Usuario.php';
require_once __DIR__ . '/models/Bingo.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BingoController.php';

// Obtener la acción de la URL
$action = $_GET['action'] ?? 'login';

// Enrutador
switch ($action) {
    // Login - mostrar formulario
    case 'login':
        include __DIR__ . '/views/login.php';
        break;

        // Login - procesar formulario (POST)
    case 'login_post':
        $auth = new AuthController();
        $auth->login();
        break;

    // Login - procesar formulario (POST) con AJAX
    case 'login_ajax':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . getBaseUrl());
            exit();
        }
        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $usuarioModel = new Usuario();
        $result = $usuarioModel->login($usuario, $password);
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
        break;

    // Dashboard principal (requiere sesión)
    case 'dashboard':
        $auth = new AuthController();
        $auth->dashboard();
        break;

    // Cerrar sesión
    case 'logout':
        $auth = new AuthController();
        $auth->logout();
        break;

    // === MÓDULO DE BINGOS ===
    // Mostrar formulario de nuevo bingo
    case 'nuevo_bingo':
        $bingoCtrl = new BingoController();
        $bingoCtrl->nuevo();
        break;

        // Guardar nuevo bingo (POST AJAX)
    case 'guardar_bingo':
        $bingoCtrl = new BingoController();
        $bingoCtrl->guardar();
        break;

    // Ver bingo (solo finalizados)
    case 'ver_bingo':
        $bingoCtrl = new BingoController();
        $bingoCtrl->ver();
        break;

    // Editar bingo
    case 'editar_bingo':
        $bingoCtrl = new BingoController();
        $bingoCtrl->editar();
        break;

    // Actualizar bingo (POST AJAX)
    case 'actualizar_bingo':
        $bingoCtrl = new BingoController();
        $bingoCtrl->actualizar();
        break;

    // Sin permiso
    case 'sin_permiso':
        echo "<h1>403 - Sin permisos</h1>";
        echo "<p>No tienes permisos para acceder a esta sección.</p>";
        echo "<a href='" . getBaseUrl() . "'>Volver al inicio</a>";
        break;

    // Ruta por defecto → login
    default:
        include __DIR__ . '/views/login.php';
        break;
}