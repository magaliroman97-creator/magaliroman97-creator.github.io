<?php
$db = new SQLite3('stock.db');
$db->exec("CREATE TABLE IF NOT EXISTS stock (id INTEGER PRIMARY KEY, cantidad INTEGER)");
$result = $db->query("SELECT COUNT(*) as total FROM stock");
$row = $result->fetchArray();
if ($row['total'] == 0) {
    $db->exec("INSERT INTO stock (cantidad) VALUES (10)"); // stock inicial
}
echo "Base de datos inicializada.";
?>