<?php
require_once __DIR__ . '/config/session_admin.php';
require_once __DIR__ . '/../dashboard/config/database.php';

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        include __DIR__ . '/views/jugador_login.php';
        break;

    case 'login_post':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit();
        }

        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($usuario) || empty($password)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Todos los campos son obligatorios']);
            exit();
        }

        $db = Database::getInstance();
        $user = $db->fetch(
            "SELECT u.*, r.nombre_rol 
             FROM usuarios u 
             INNER JOIN roles r ON u.id_rol = r.id_rol 
             WHERE u.usuario = :usuario AND u.activo = 1 AND u.id_rol = 3",
            [':usuario' => $usuario]
        );

        if (!$user) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Jugador no encontrado']);
            exit();
        }

        if (!password_verify($password, $user['password_hash'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Contraseña incorrecta']);
            exit();
        }

        $_SESSION['jugador_id'] = $user['id_usuario'];
        $_SESSION['jugador_nombre'] = $user['nombre'];
        $_SESSION['jugador_apellido'] = $user['apellido'];
        $_SESSION['jugador_usuario'] = $user['usuario'];

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Login exitoso']);
        exit();
        break;

    case 'bingos':
        if (!isset($_SESSION['jugador_id'])) {
            header('Location: ' . baseUrlAdmin() . '?action=login');
            exit();
        }

        $jugador = [
            'id' => $_SESSION['jugador_id'],
            'nombre' => $_SESSION['jugador_nombre'],
            'apellido' => $_SESSION['jugador_apellido'],
            'usuario' => $_SESSION['jugador_usuario']
        ];

        $db = Database::getInstance();
        $bingos = $db->fetchAll(
            "SELECT b.*, tb.nombre_tipo 
             FROM bingos b
             INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo
             WHERE DATE(b.created_at) = CURDATE()
             ORDER BY b.estado ASC, b.created_at DESC"
        );

        include __DIR__ . '/views/jugador_bingos.php';
        break;

        case 'jugar':
        if (!isset($_SESSION['jugador_id'])) {
            header('Location: ' . baseUrlAdmin() . '?action=login');
            exit();
        }

        $id_bingo = (int)($_GET['id'] ?? 0);
        if ($id_bingo <= 0) {
            header('Location: ' . baseUrlAdmin() . '?action=bingos');
            exit();
        }

        $jugador = [
            'id' => $_SESSION['jugador_id'],
            'nombre' => $_SESSION['jugador_nombre'],
            'apellido' => $_SESSION['jugador_apellido'],
            'usuario' => $_SESSION['jugador_usuario']
        ];

        $db = Database::getInstance();
        $bingo = $db->fetch(
            "SELECT b.*, tb.nombre_tipo 
             FROM bingos b
             INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo
             WHERE b.id_bingo = :id",
            [':id' => $id_bingo]
        );

        if (!$bingo) {
            header('Location: ' . baseUrlAdmin() . '?action=bingos');
            exit();
        }

        // Obtener números ya sorteados
        $numeros_sorteados = $db->fetchAll(
            "SELECT numero FROM numeros_sorteados WHERE id_bingo = :id ORDER BY created_at ASC",
            [':id' => $id_bingo]
        );
        $numeros_array = array_map(function($n) { return (int)$n['numero']; }, $numeros_sorteados);

        // Si está activo (estado=1) y no hay números, lo pasamos a proceso (estado=2)
        if ($bingo['estado'] == 1 && empty($numeros_array)) {
            $db->execute("UPDATE bingos SET estado = 2, fecha_hora_inicio = NOW() WHERE id_bingo = :id", [':id' => $id_bingo]);
            $bingo['estado'] = 2;
        }

        include __DIR__ . '/views/jugador_jugar.php';
        break;

        // API: Obtener datos del bingo (JSON) - incluye banco de números y sorteados
    case 'api_bingo':
        header('Content-Type: application/json');
        if (!isset($_SESSION['jugador_id'])) {
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit();
        }
        $id_bingo = (int)($_GET['id'] ?? 0);
        $db = Database::getInstance();
        $bingo = $db->fetch(
            "SELECT b.*, tb.nombre_tipo FROM bingos b INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo WHERE b.id_bingo = :id",
            [':id' => $id_bingo]
        );
        if (!$bingo) {
            echo json_encode(['success' => false, 'message' => 'Bingo no encontrado']);
            exit();
        }
        
        // Obtener números sorteados (solo los números)
        $numeros_db = $db->fetchAll(
            "SELECT ns.numero, ns.tipo_sorteo, bn.opuesto 
             FROM numeros_sorteados ns 
             LEFT JOIN banco_de_numeros bn ON ns.numero = bn.numero
             WHERE ns.id_bingo = :id 
             ORDER BY ns.orden ASC",
            [':id' => $id_bingo]
        );
        
        $numeros_sorteados = [];
        $numeros_opuestos = [];
        foreach ($numeros_db as $n) {
            $numeros_sorteados[] = (int)$n['numero'];
            if ($n['tipo_sorteo'] === 'loco') {
                $numeros_opuestos[] = (int)$n['numero'];
            }
        }
        
        // Obtener banco completo de números (1-90 con opuestos)
        $banco = $db->fetchAll("SELECT numero, opuesto FROM banco_de_numeros ORDER BY id");
        
        $bingo['numeros_sorteados'] = $numeros_sorteados;
        $bingo['banco_numeros'] = $banco;
        $bingo['success'] = true;
        echo json_encode($bingo);
        exit();
        break;

        // API: Guardar números sorteados (enviados desde JS)
        case 'api_sortear':
            header('Content-Type: application/json');
            if (!isset($_SESSION['jugador_id'])) {
                echo json_encode(['success' => false, 'message' => 'No autorizado']);
                exit();
            }
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['success' => false, 'message' => 'Método no permitido']);
                exit();
            }
        
            $id_bingo = (int)($_POST['id_bingo'] ?? 0);
            $numeros_json = $_POST['numeros'] ?? '[]';
            $numeros = json_decode($numeros_json, true);
        
            if (empty($numeros) || !is_array($numeros)) {
                echo json_encode(['success' => false, 'message' => 'No hay números para guardar']);
                exit();
            }
        
            $db = Database::getInstance();
        
            // Verificar que el bingo existe y no está finalizado
            $bingo = $db->fetch("SELECT * FROM bingos WHERE id_bingo = :id", [':id' => $id_bingo]);
            if (!$bingo || $bingo['estado'] == 3) {
                echo json_encode(['success' => false, 'message' => 'Bingo no disponible']);
                exit();
            }

            // Obtener tipo de bingo para saber si es loco o normal
            $tipo_bingo = $db->fetch("SELECT tb.nombre_tipo FROM tipos_bingo tb INNER JOIN bingos b ON b.id_tipo_bingo = tb.id_tipo_bingo WHERE b.id_bingo = :id", [':id' => $id_bingo]);
            $tipo_sorteo = ($tipo_bingo && strtolower($tipo_bingo['nombre_tipo']) === 'loco') ? 'loco' : 'normal';

            // Obtener el último orden
            $ultimo = $db->fetch("SELECT MAX(orden) as max_orden FROM numeros_sorteados WHERE id_bingo = :id", [':id' => $id_bingo]);
            $orden = ($ultimo['max_orden'] ?? 0);

            try {
                foreach ($numeros as $item) {
                    $orden++;
                    $db->insert(
                        "INSERT INTO numeros_sorteados (id_bingo, numero, tipo_sorteo, orden) VALUES (:id_bingo, :numero, :tipo, :orden)",
                        [
                            ':id_bingo' => $id_bingo,
                            ':numero' => $item['numero'],
                            ':tipo' => $tipo_sorteo,
                            ':orden' => $orden
                        ]
                    );
                }
            
                // Actualizar fecha del último número
                $db->execute("UPDATE bingos SET fecha_hora_ultimo_numero = NOW() WHERE id_bingo = :id", [':id' => $id_bingo]);
            
                echo json_encode(['success' => true, 'message' => 'Números guardados']);
            } catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()]);
            }
            exit();
            break;

        // API: Cambiar estado del bingo
    case 'api_estado':
        header('Content-Type: application/json');
        if (!isset($_SESSION['jugador_id'])) {
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit();
        }
        $id_bingo = (int)($_POST['id_bingo'] ?? 0);
        $nuevo_estado = (int)($_POST['estado'] ?? 0);
        $db = Database::getInstance();
        
        // Si se va a finalizar (estado 3), registrar la venta
        if ($nuevo_estado == 3) {
            $bingo = $db->fetch("SELECT * FROM bingos WHERE id_bingo = :id", [':id' => $id_bingo]);
            if ($bingo) {
                // Registrar venta con la ganancia calculada
                $db->insert(
                    "INSERT INTO ventas (id_bingo, ganancia) VALUES (:id_bingo, :ganancia)",
                    [':id_bingo' => $id_bingo, ':ganancia' => $bingo['ganancia']]
                );
            }
        }
        
        $db->execute("UPDATE bingos SET estado = :estado WHERE id_bingo = :id", [':id' => $id_bingo, ':estado' => $nuevo_estado]);
        echo json_encode(['success' => true]);
        exit();
        break;

    case 'logout':
        unset($_SESSION['jugador_id']);
        unset($_SESSION['jugador_nombre']);
        unset($_SESSION['jugador_apellido']);
        unset($_SESSION['jugador_usuario']);
        header('Location: ' . baseUrlAdmin() . '?action=login');
        exit();
        break;

    default:
        include __DIR__ . '/views/jugador_login.php';
        break;
}
