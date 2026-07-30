<?php
/**
 * Crear un jugador en la tabla usuarios con rol jugador (id_rol=3)
 */
require_once __DIR__ . '/config/database.php';

$db = Database::getInstance();

$existe = $db->fetch("SELECT COUNT(*) as total FROM usuarios WHERE usuario = 'jugador1' AND id_rol = 3");

if ($existe['total'] > 0) {
    echo "El jugador 'jugador1' ya existe.\n";
    exit();
}

$password_hash = password_hash('123456', PASSWORD_DEFAULT);

try {
    $db->insert(
        "INSERT INTO usuarios (nombre, apellido, usuario, password_hash, id_rol, activo) 
         VALUES (:nombre, :apellido, :usuario, :password_hash, 3, 1)",
        [
            ':nombre' => 'Jugador',
            ':apellido' => 'Uno',
            ':usuario' => 'jugador1',
            ':password_hash' => $password_hash
        ]
    );
    echo "Jugador creado:\n";
    echo "   Usuario: jugador1\n";
    echo "   Clave: 123456\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
