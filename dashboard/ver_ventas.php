<?php
require_once __DIR__ . '/config/database.php';
$db = Database::getInstance();
$cols = $db->fetchAll("SHOW COLUMNS FROM ventas");
foreach ($cols as $c) {
    echo "{$c['Field']} - {$c['Type']}\n";
}
