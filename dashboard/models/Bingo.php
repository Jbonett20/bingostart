<?php
require_once __DIR__ . '/../config/database.php';

class Bingo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Obtener tipos de bingo disponibles
     */
    public function getTiposBingo() {
        return $this->db->fetchAll("SELECT * FROM tipos_bingo ORDER BY id_tipo_bingo");
    }

    /**
     * Crear un nuevo bingo
     */
    public function crear($datos) {
        $sql = "INSERT INTO bingos (
                    id_usuario_creador, id_tipo_bingo, cartones_por_fraccion,
                    valor_fraccion, fracciones_vendidas, cartones_vendidos,
                    premio_bingo, lleva_lineas, cantidad_lineas, precio_linea,
                    lleva_cuatro_esquinas, premio_cuatro_esquinas,
                    velocidad_segundos, estado, ganancia
                ) VALUES (
                    :id_usuario_creador, :id_tipo_bingo, :cartones_por_fraccion,
                    :valor_fraccion, :fracciones_vendidas, :cartones_vendidos,
                    :premio_bingo, :lleva_lineas, :cantidad_lineas, :precio_linea,
                    :lleva_cuatro_esquinas, :premio_cuatro_esquinas,
                    :velocidad_segundos, 1, :ganancia
                )";

        try {
            $id = $this->db->insert($sql, [
                ':id_usuario_creador' => $datos['id_usuario_creador'],
                ':id_tipo_bingo' => $datos['id_tipo_bingo'],
                ':cartones_por_fraccion' => $datos['cartones_por_fraccion'],
                ':valor_fraccion' => $datos['valor_fraccion'],
                ':fracciones_vendidas' => $datos['fracciones_vendidas'],
                ':cartones_vendidos' => $datos['cartones_vendidos'],
                ':premio_bingo' => $datos['premio_bingo'],
                ':lleva_lineas' => $datos['lleva_lineas'],
                ':cantidad_lineas' => $datos['cantidad_lineas'],
                ':precio_linea' => $datos['precio_linea'],
                ':lleva_cuatro_esquinas' => $datos['lleva_cuatro_esquinas'],
                ':premio_cuatro_esquinas' => $datos['premio_cuatro_esquinas'],
                ':velocidad_segundos' => $datos['velocidad_segundos'],
                ':ganancia' => $datos['ganancia']
            ]);

            return [
                'success' => true,
                'message' => 'Bingo #' . $id . ' creado exitosamente',
                'id_bingo' => $id
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Error al crear bingo: ' . $e->getMessage()
            ];
        }
    }
}
