<?php
$db = new SQLite3('stock.db');

$valor = intval($_POST['valor']);
$accion = $_POST['accion'];

$result = $db->query("SELECT cantidad FROM stock WHERE id = 1");
$stock = $result->fetchArray()['cantidad'];

if ($accion === 'sumar') {
    $nuevoStock = $stock + $valor;
    $db->exec("UPDATE stock SET cantidad = $nuevoStock WHERE id = 1");
    header("Location: index.php?msg=Se sumaron $valor unidades. Nuevo stock: $nuevoStock");
    exit;
}

if ($accion === 'restar') {
    if ($valor > $stock) {
        header("Location: index.php?msg=Error: No hay suficiente stock para restar $valor unidades.");
        exit;
    } else {
        $nuevoStock = $stock - $valor;
        $db->exec("UPDATE stock SET cantidad = $nuevoStock WHERE id = 1");
        header("Location: index.php?msg=Se restaron $valor unidades. Nuevo stock: $nuevoStock");
        exit;
    }
}
?>