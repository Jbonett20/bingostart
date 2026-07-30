
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function login($usuario, $password) {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.usuario = :usuario AND u.activo = 1";
        
        $user = $this->db->fetch($sql, [':usuario' => $usuario]);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Usuario no encontrado o inactivo'];
        }

        if ($user['id_rol'] != 1 && $user['id_rol'] != 2) {
            return ['success' => false, 'message' => 'No tienes permisos de administrador'];
        }

        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Contraseña incorrecta'];
        }

        // La sesión ya está iniciada en session.php, solo asignamos variables
        $_SESSION['usuario_id'] = $user['id_usuario'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_apellido'] = $user['apellido'];
        $_SESSION['usuario_user'] = $user['usuario'];
        $_SESSION['usuario_rol'] = (int)$user['id_rol'];
        $_SESSION['usuario_rol_nombre'] = $user['nombre_rol'];

        return ['success' => true, 'message' => 'Login exitoso', 'user' => $user];
    }

    public function getAdministradores() {
        $sql = "SELECT u.*, r.nombre_rol 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.id_rol IN (1, 2)";
        return $this->db->fetchAll($sql);
    }

    public function crearAdmin($datos) {
        $password_hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO usuarios (nombre, apellido, usuario, password_hash, id_rol, activo) 
                VALUES (:nombre, :apellido, :usuario, :password_hash, :id_rol, 1)";
        
        try {
            $this->db->insert($sql, [
                ':nombre' => $datos['nombre'],
                ':apellido' => $datos['apellido'],
                ':usuario' => $datos['usuario'],
                ':password_hash' => $password_hash,
                ':id_rol' => $datos['id_rol'] ?? 2
            ]);
            return ['success' => true, 'message' => 'Administrador creado exitosamente'];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return ['success' => false, 'message' => 'El nombre de usuario ya existe'];
            }
            return ['success' => false, 'message' => 'Error al crear administrador: ' . $e->getMessage()];
        }
    }
}
