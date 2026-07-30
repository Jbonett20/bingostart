<?php
/**
 * Crear tabla jugadores y jugador predeterminado
 */
require_once __DIR__ . '/config/database.php';

$db = Database::getInstance();

// Crear tabla jugadores
$sql = "CREATE TABLE IF NOT EXISTS jugadores (
    id_jugador INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

$db->execute($sql);
echo "✅ Tabla 'jugadores' creada o ya existente.\n";

// Crear jugador predeterminado
$existe = $db->fetch("SELECT COUNT(*) as total FROM jugadores WHERE usuario = 'jugador1'");

if ($existe['total'] == 0) {
    $password_hash = password_hash('123456', PASSWORD_DEFAULT);
    $db->insert(
        "INSERT INTO jugadores (nombre, apellido, usuario, password_hash, email, activo) 
         VALUES (:nombre, :apellido, :usuario, :password_hash, :email, 1)",
        [
            ':nombre' => 'Jugador',
            ':apellido' => 'Uno',
            ':usuario' => 'jugador1',
            ':password_hash' => $password_hash,
            ':email' => 'jugador1@bingostart.com'
        ]
    );
    echo "✅ Jugador 'jugador1' creado (clave: 123456)\n";
} else {
    echo "✅ El jugador 'jugador1' ya existe.\n";
}
