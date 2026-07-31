<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../models/Bingo.php';

class BingoController {
    private $bingoModel;

    public function __construct() {
        $this->bingoModel = new Bingo();
    }

    /**
     * Mostrar formulario de nuevo bingo
     */
    public function nuevo() {
        requireAdmin();
        $usuario = getUsuarioSesion();
        $tipos_bingo = $this->bingoModel->getTiposBingo();
        include __DIR__ . '/../views/nuevo_bingo.php';
    }

    /**
     * Guardar nuevo bingo (AJAX POST)
     */
    public function guardar() {
        requireAdmin();

        // Solo aceptar POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // Si es GET, redirigir a nuevo_bingo
            header('Location: ' . getBaseUrl() . '?action=nuevo_bingo');
            exit();
        }

        $usuario = getUsuarioSesion();

        // Recoger y sanitizar datos
        $lleva_lineas = isset($_POST['lleva_lineas']) ? 1 : 0;
        $lleva_cuatro_esquinas = isset($_POST['lleva_cuatro_esquinas']) ? 1 : 0;

        $datos = [
            'id_usuario_creador' => $usuario['id'],
            'id_tipo_bingo' => (int)($_POST['id_tipo_bingo'] ?? 0),
            'cartones_por_fraccion' => (int)($_POST['cartones_por_fraccion'] ?? 6),
            'valor_fraccion' => floatval($_POST['valor_fraccion'] ?? 0),
            'fracciones_vendidas' => (int)($_POST['fracciones_vendidas'] ?? 0),
            'cartones_vendidos' => (int)($_POST['cartones_vendidos'] ?? 0),
            'premio_bingo' => floatval($_POST['premio_bingo'] ?? 0),
            'lleva_lineas' => $lleva_lineas,
            'cantidad_lineas' => $lleva_lineas ? (int)($_POST['cantidad_lineas'] ?? 0) : 0,
            'precio_linea' => $lleva_lineas ? floatval($_POST['precio_linea'] ?? 0) : 0,
            'lleva_cuatro_esquinas' => $lleva_cuatro_esquinas,
            'premio_cuatro_esquinas' => $lleva_cuatro_esquinas ? floatval($_POST['premio_cuatro_esquinas'] ?? 0) : 0,
            'velocidad_segundos' => (int)($_POST['velocidad_segundos'] ?? 5),
            'ganancia' => floatval($_POST['ganancia'] ?? 0)
        ];

        // Validaciones
        if ($datos['id_tipo_bingo'] <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Selecciona un tipo de bingo']);
            exit();
        }

        if ($datos['valor_fraccion'] <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'El valor de la fracción debe ser mayor a 0']);
            exit();
        }

        if ($datos['premio_bingo'] <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'El premio de bingo debe ser mayor a 0']);
            exit();
        }

        if ($datos['ganancia'] < 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Los premios superan el total vendido. Revisa los valores.']);
            exit();
        }

        $result = $this->bingoModel->crear($datos);

        header('Content-Type: application/json');
        echo json_encode($result);
        exit();
    }

    /**
     * Ver bingo (solo finalizados)
     */
    public function ver() {
        requireAdmin();
        $id_bingo = (int)($_GET['id'] ?? 0);
        if ($id_bingo <= 0) {
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        }

        $db = Database::getInstance();
        $bingo = $db->fetch(
            "SELECT b.*, tb.nombre_tipo, u.nombre as creador_nombre, u.apellido as creador_apellido,
                    (SELECT COUNT(*) FROM numeros_sorteados WHERE id_bingo = b.id_bingo) as total_numeros
             FROM bingos b
             INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo
             LEFT JOIN usuarios u ON b.id_usuario_creador = u.id_usuario
             WHERE b.id_bingo = :id",
            [':id' => $id_bingo]
        );

        if (!$bingo) {
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        }

        $numeros_sorteados = $db->fetchAll(
            "SELECT ns.numero, ns.tipo_sorteo, ns.orden, bn.opuesto
             FROM numeros_sorteados ns
             LEFT JOIN banco_de_numeros bn ON ns.numero = bn.numero
             WHERE ns.id_bingo = :id
             ORDER BY ns.orden ASC",
            [':id' => $id_bingo]
        );

        $usuario = getUsuarioSesion();
        include __DIR__ . '/../views/ver_bingo.php';
    }

    /**
     * Mostrar formulario de editar bingo
     */
    public function editar() {
        requireAdmin();
        $id_bingo = (int)($_GET['id'] ?? 0);
        if ($id_bingo <= 0) {
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        }

        $db = Database::getInstance();
        $bingo = $db->fetch(
            "SELECT b.*, tb.nombre_tipo 
             FROM bingos b
             INNER JOIN tipos_bingo tb ON b.id_tipo_bingo = tb.id_tipo_bingo
             WHERE b.id_bingo = :id",
            [':id' => $id_bingo]
        );

        if (!$bingo) {
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        }

        $usuario = getUsuarioSesion();
        $tipos_bingo = $this->bingoModel->getTiposBingo();
        include __DIR__ . '/../views/editar_bingo.php';
    }

    /**
     * Actualizar bingo (POST AJAX)
     */
    public function actualizar() {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . getBaseUrl() . '?action=dashboard');
            exit();
        }

        $id_bingo = (int)($_POST['id_bingo'] ?? 0);
        if ($id_bingo <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'ID de bingo inválido']);
            exit();
        }

        $db = Database::getInstance();
        $bingo_actual = $db->fetch("SELECT * FROM bingos WHERE id_bingo = :id", [':id' => $id_bingo]);

        if (!$bingo_actual) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Bingo no encontrado']);
            exit();
        }

        // Si está en proceso, no permitir cambiar tipo de bingo
        $puede_cambiar_tipo = ($bingo_actual['estado'] == 1);

        $lleva_lineas = isset($_POST['lleva_lineas']) ? 1 : 0;
        $lleva_cuatro_esquinas = isset($_POST['lleva_cuatro_esquinas']) ? 1 : 0;

        $id_tipo_bingo = $puede_cambiar_tipo ? (int)($_POST['id_tipo_bingo'] ?? $bingo_actual['id_tipo_bingo']) : $bingo_actual['id_tipo_bingo'];

        $datos = [
            ':id_tipo_bingo' => $id_tipo_bingo,
            ':cartones_por_fraccion' => (int)($_POST['cartones_por_fraccion'] ?? $bingo_actual['cartones_por_fraccion']),
            ':valor_fraccion' => floatval($_POST['valor_fraccion'] ?? $bingo_actual['valor_fraccion']),
            ':fracciones_vendidas' => (int)($_POST['fracciones_vendidas'] ?? $bingo_actual['fracciones_vendidas']),
            ':cartones_vendidos' => (int)($_POST['cartones_vendidos'] ?? $bingo_actual['cartones_vendidos']),
            ':premio_bingo' => floatval($_POST['premio_bingo'] ?? $bingo_actual['premio_bingo']),
            ':lleva_lineas' => $lleva_lineas,
            ':cantidad_lineas' => $lleva_lineas ? (int)($_POST['cantidad_lineas'] ?? 0) : 0,
            ':precio_linea' => $lleva_lineas ? floatval($_POST['precio_linea'] ?? 0) : 0,
            ':lleva_cuatro_esquinas' => $lleva_cuatro_esquinas,
            ':premio_cuatro_esquinas' => $lleva_cuatro_esquinas ? floatval($_POST['premio_cuatro_esquinas'] ?? 0) : 0,
            ':velocidad_segundos' => (int)($_POST['velocidad_segundos'] ?? $bingo_actual['velocidad_segundos']),
            ':ganancia' => floatval($_POST['ganancia'] ?? $bingo_actual['ganancia']),
            ':id_bingo' => $id_bingo
        ];

        // Validaciones
        if ($datos[':valor_fraccion'] <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'El valor de la fracción debe ser mayor a 0']);
            exit();
        }

        if ($datos[':premio_bingo'] <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'El premio de bingo debe ser mayor a 0']);
            exit();
        }

        if ($datos[':ganancia'] < 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Los premios superan el total vendido. Revisa los valores.']);
            exit();
        }

        try {
            $sql = "UPDATE bingos SET 
                        id_tipo_bingo = :id_tipo_bingo,
                        cartones_por_fraccion = :cartones_por_fraccion,
                        valor_fraccion = :valor_fraccion,
                        fracciones_vendidas = :fracciones_vendidas,
                        cartones_vendidos = :cartones_vendidos,
                        premio_bingo = :premio_bingo,
                        lleva_lineas = :lleva_lineas,
                        cantidad_lineas = :cantidad_lineas,
                        precio_linea = :precio_linea,
                        lleva_cuatro_esquinas = :lleva_cuatro_esquinas,
                        premio_cuatro_esquinas = :premio_cuatro_esquinas,
                        velocidad_segundos = :velocidad_segundos,
                        ganancia = :ganancia
                    WHERE id_bingo = :id_bingo";

            $db->execute($sql, $datos);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Bingo #' . $id_bingo . ' actualizado correctamente']);
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error al actualizar: ' . $e->getMessage()]);
        }
        exit();
    }
}
