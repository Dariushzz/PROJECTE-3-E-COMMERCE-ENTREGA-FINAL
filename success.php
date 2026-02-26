<?php
session_start();
require_once 'config.php';

// Verificar que venimos de un pago válido
if (!isset($_GET['session_id']) || empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$session_id = $_GET['session_id'];

// Calcular totales
$subtotal = 0;
foreach ($_SESSION['carrito'] as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
}
$iva = $subtotal * 0.21;
$total = $subtotal + $iva;

// ===== GUARDAR PEDIDO EN LA BASE DE DATOS =====
$stmt = $pdo->prepare("INSERT INTO pedidos (subtotal, iva, total, stripe_session_id) VALUES (?, ?, ?, ?)");
$stmt->execute([$subtotal, $iva, $total, $session_id]);
$pedido_id = $pdo->lastInsertId();

// Insertar cada producto del carrito
$stmt = $pdo->prepare("INSERT INTO pedido_items (pedido_id, producto_nombre, precio, cantidad) VALUES (?, ?, ?, ?)");
foreach ($_SESSION['carrito'] as $item) {
    $stmt->execute([$pedido_id, $item['nombre'], $item['precio'], $item['cantidad']]);
}

// Guardar carrito para mostrar resumen y luego vaciar
$carrito_guardado = $_SESSION['carrito'];
unset($_SESSION['carrito']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago completado - DarrenMarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <h1>🃏 DarrenMarket</h1>
        <p>Coleccionista de cartas español · Sígueme en Instagram <a href="https://instagram.com/darren.tcg" target="_blank" class="ig-link">@darren.tcg</a></p>
    </div>
</header>

<nav>
    <a href="index.php">Todas</a>
    <a href="index.php?categoria=Berserk">Berserk</a>
    <a href="index.php?categoria=Naruto">Naruto</a>
    <a href="carrito.php" class="cart-link">0 En Carrito 🛒</a>
</nav>

<main>
    <div class="success-box">
        <h2>✅ ¡Pago completado!</h2>
        <p>Tu pedido <strong>#<?= $pedido_id ?></strong> se ha procesado correctamente.</p>
    </div>

    <h2>Resumen del pedido</h2>
    <table class="carrito-table">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($carrito_guardado as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>
                    <td><?= number_format($item['precio'], 2) ?> €</td>
                    <td><?= $item['cantidad'] ?></td>
                    <td><?= number_format($item['precio'] * $item['cantidad'], 2) ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totales">
        <p>Subtotal: <strong><?= number_format($subtotal, 2) ?> €</strong></p>
        <p>IVA (21%): <strong><?= number_format($iva, 2) ?> €</strong></p>
        <p class="total-final">Total pagado: <strong><?= number_format($total, 2) ?> €</strong></p>
    </div>

    <div class="cart-actions">
        <a href="index.php" class="btn-volver">← Volver a la tienda</a>
    </div>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>

</body>
</html>
