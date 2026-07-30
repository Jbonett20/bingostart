<?php
require_once __DIR__ . '/config/database.php';
$db = Database::getInstance();
$roles = $db->fetchAll("SELECT * FROM roles");
echo "Roles disponibles:\n";
foreach ($roles as $r) {
    echo "ID: {$r['id_rol']} - {$r['nombre_rol']}\n";
}
