<?php
session_start();

$totalItems = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $totalItems += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago cancelado - DarrenMarket</title>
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
    <a href="carrito.php" class="cart-link"><?= $totalItems ?> En Carrito 🛒</a>
</nav>

<main>
    <div class="cancel-box">
        <h2>❌ Pago cancelado</h2>
        <p>Has cancelado el pago. Tu carrito sigue intacto.</p>
        <a href="carrito.php" class="btn-volver">← Volver al carrito</a>
    </div>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>
</body>
</html>
