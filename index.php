<?php
$db = new SQLite3('stock.db');
$result = $db->query("SELECT cantidad FROM stock WHERE id = 1");
$stock = $result->fetchArray()['cantidad'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Stock</title>
</head>
<body>
    <h1>Gestión de Stock</h1>
    <p>Stock actual: <strong><?= $stock ?></strong></p>

    <form method="post" action="procesar.php">
        <input type="number" name="valor" placeholder="Cantidad" required>
        <button type="submit" name="accion" value="sumar">Sumar</button>
        <button type="submit" name="accion" value="restar">Restar</button>
    </form>

    <?php if (isset($_GET['msg'])): ?>
        <p><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>
</body>
</html>