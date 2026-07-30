<?php
require_once __DIR__ . '/config/database.php';

$db = Database::getInstance();

$campos = ['fecha_hora_inicio', 'fecha_hora_ultimo_numero'];

foreach ($campos as $campo) {
    try {
        $db->execute("ALTER TABLE bingos ADD COLUMN $campo DATETIME DEFAULT NULL");
        echo "Columna '$campo' agregada.\n";
    } catch (PDOException $e) {
        // Puede que ya exista
        if (strpos($e->getMessage(), 'Duplicate') !== false) {
            echo "Columna '$campo' ya existe.\n";
        } else {
            echo "Error con '$campo': " . $e->getMessage() . "\n";
        }
    }
}

echo "Listo.\n";
