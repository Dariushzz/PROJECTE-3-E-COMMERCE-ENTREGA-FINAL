<?php
session_start();
require_once 'config.php';

$pedido_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Buscar el pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    header("Location: admin.php");
    exit;
}

// Buscar los items del pedido
$stmt = $pdo->prepare("SELECT * FROM pedido_items WHERE pedido_id = ?");
$stmt->execute([$pedido_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido #<?= $pedido_id ?> - DarrenMarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <h1>🃏 DarrenMarket - Administración</h1>
        <p>Detalle del pedido</p>
    </div>
</header>

<nav>
    <a href="index.php">← Volver a la tienda</a>
    <a href="admin.php">Informe de ventas</a>
</nav>

<main>
    <h2>Pedido #<?= $pedido_id ?></h2>
    <p><strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></p>

    <table class="carrito-table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['producto_nombre']) ?></td>
                    <td><?= number_format($item['precio'], 2) ?> €</td>
                    <td><?= $item['cantidad'] ?></td>
                    <td><?= number_format($item['precio'] * $item['cantidad'], 2) ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totales">
        <p>Subtotal: <strong><?= number_format($pedido['subtotal'], 2) ?> €</strong></p>
        <p>IVA (21%): <strong><?= number_format($pedido['iva'], 2) ?> €</strong></p>
        <p class="total-final">Total: <strong><?= number_format($pedido['total'], 2) ?> €</strong></p>
    </div>

    <div class="cart-actions">
        <a href="admin.php" class="btn-volver">← Volver al informe</a>
    </div>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>

</body>
</html>
