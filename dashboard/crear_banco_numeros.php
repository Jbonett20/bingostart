<?php
require_once __DIR__ . '/config/database.php';

$db = Database::getInstance();

// 1. Crear tabla
$db->execute("DROP TABLE IF EXISTS banco_de_numeros");
$db->execute("CREATE TABLE banco_de_numeros (
    id INT PRIMARY KEY,
    numero INT NOT NULL,
    opuesto INT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

echo "Tabla banco_de_numeros creada.\n";

// 2. Insertar datos
$datos = [
    [1, 1, NULL], [2, 2, NULL], [3, 3, NULL], [4, 4, NULL], [5, 5, NULL],
    [6, 6, NULL], [7, 7, NULL], [8, 8, NULL], [9, 9, NULL], [10, 10, NULL],
    [11, 11, NULL], [12, 12, 21], [13, 13, 31], [14, 14, 41], [15, 15, 51],
    [16, 16, 61], [17, 17, 71], [18, 18, 81], [19, 19, 91], [20, 20, NULL],
    [21, 21, 12], [22, 22, NULL], [23, 23, 32], [24, 24, 42], [25, 25, 52],
    [26, 26, 62], [27, 27, 72], [28, 28, 82], [29, 29, 92], [30, 30, NULL],
    [31, 31, 13], [32, 32, 23], [33, 33, NULL], [34, 34, 43], [35, 35, 53],
    [36, 36, 63], [37, 37, 73], [38, 38, 83], [39, 39, 93], [40, 40, NULL],
    [41, 41, 14], [42, 42, 24], [43, 43, 34], [44, 44, NULL], [45, 45, 54],
    [46, 46, 64], [47, 47, 74], [48, 48, 84], [49, 49, 94], [50, 50, NULL],
    [51, 51, 15], [52, 52, 25], [53, 53, 35], [54, 54, 45], [55, 55, NULL],
    [56, 56, 65], [57, 57, 75], [58, 58, 85], [59, 59, 95], [60, 60, NULL],
    [61, 61, 16], [62, 62, 26], [63, 63, 36], [64, 64, 46], [65, 65, 56],
    [66, 66, NULL], [67, 67, 76], [68, 68, 86], [69, 69, 96], [70, 70, NULL],
    [71, 71, 17], [72, 72, 27], [73, 73, 37], [74, 74, 47], [75, 75, 57],
    [76, 76, 67], [77, 77, NULL], [78, 78, 87], [79, 79, 97], [80, 80, NULL],
    [81, 81, 18], [82, 82, 28], [83, 83, 38], [84, 84, 48], [85, 85, 58],
    [86, 86, 68], [87, 87, 78], [88, 88, NULL], [89, 89, 98], [90, 90, NULL]
];

$stmt = $db->prepare("INSERT INTO banco_de_numeros (id, numero, opuesto) VALUES (:id, :numero, :opuesto)");
foreach ($datos as $d) {
    $stmt->execute([':id' => $d[0], ':numero' => $d[1], ':opuesto' => $d[2]]);
}

echo "90 registros insertados en banco_de_numeros.\n";

// 3. Modificar columna tipo_sorteo en numeros_sorteados para usar 'normal' o 'loco'
try {
    $db->execute("ALTER TABLE numeros_sorteados MODIFY COLUMN tipo_sorteo VARCHAR(10) DEFAULT 'normal' COMMENT 'normal, loco'");
    echo "Columna tipo_sorteo modificada.\n";
} catch (PDOException $e) {
    echo "Nota: " . $e->getMessage() . "\n";
}

echo "\n✅ Todo listo.\n";
