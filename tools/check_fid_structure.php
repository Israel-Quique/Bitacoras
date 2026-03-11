<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=vitacoraagbc', 'root', '');

echo "Estructura de fuel_invoice_details:" . PHP_EOL;
$result = $pdo->query('DESC fuel_invoice_details');
while ($col = $result->fetch(PDO::FETCH_ASSOC)) {
    echo $col['Field'] . ' (' . $col['Type'] . ', null=' . $col['Null'] . ')' . PHP_EOL;
}

$pdo = null;
