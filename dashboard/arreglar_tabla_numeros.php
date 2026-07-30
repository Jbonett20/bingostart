<?php
require_once __DIR__ . '/config/database.php';

$db = Database::getInstance();

try {
    $db->execute("ALTER TABLE numeros_sorteados ADD COLUMN orden INT NOT NULL DEFAULT 0 AFTER numero");
    echo "Columna 'orden' agregada a numeros_sorteados.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $db->execute("ALTER TABLE numeros_sorteados ADD COLUMN tipo_sorteo VARCHAR(10) DEFAULT 'normal' AFTER numero");
    echo "Columna 'tipo_sorteo' agregada a numeros_sorteados.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
