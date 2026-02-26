<?php
session_start();

// Contar items en el carrito
$totalItems = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $totalItems += $item['cantidad'];
    }
}

// Calcular totales
$subtotal = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $subtotal += $item['precio'] * $item['cantidad'];
    }
}
$iva = $subtotal * 0.21;
$total = $subtotal + $iva;
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - DarrenMarket</title>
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
    <a href="carrito.php" class="active cart-link"><?= $totalItems ?> En Carrito 🛒 </a>
</nav>


<main>
    <h2>🛒 Carrito de la compra</h2>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="carrito-vacio">
            <p>Tu carrito está vacío.</p>
            <a href="index.php" class="btn-volver"> Volver a la tienda</a>
        </div>
    <?php else: ?>
        <table class="carrito-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                    <tr>
                        <td class="producto-cell">
                            <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="" class="cart-img">
                            <?= htmlspecialchars($item['nombre']) ?>
                        </td>
                        <td><?= number_format($item['precio'], 2) ?> €</td>
                        <td>
                            <form action="update_cart.php" method="POST" class="qty-form">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button type="submit" name="action" value="decrease" class="btn-qty">−</button>
                                <span class="qty-display"><?= $item['cantidad'] ?></span>
                                <button type="submit" name="action" value="increase" class="btn-qty">+</button>
                            </form>
                        </td>
                        <td><?= number_format($item['precio'] * $item['cantidad'], 2) ?> €</td>
                        <td>
                            <form action="remove_from_cart.php" method="POST">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button type="submit" class="btn-remove">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totales">
            <p>Subtotal (sin IVA): <strong><?= number_format($subtotal, 2) ?> €</strong></p>
            <p>IVA (21%): <strong><?= number_format($iva, 2) ?> €</strong></p>
            <p class="total-final">Total: <strong><?= number_format($total, 2) ?> €</strong></p>
        </div>

        <div class="cart-actions">
            <a href="index.php" class="btn-volver"> Seguir comprando</a>
            <form action="checkout.php" method="POST">
                <button type="submit" class="btn-pagar">💳 Pagar con Stripe</button>
            </form>
        </div>
    <?php endif; ?>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>

</body>
</html>
