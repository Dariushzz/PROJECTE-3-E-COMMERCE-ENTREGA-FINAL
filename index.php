<?php
session_start();
require_once 'config.php';

// Filtro categoria
$categoria = isset($_GET['categoria']) ? $_GET['categoria'] : 'todas';

// Consultar productos
if ($categoria === 'todas') {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY categoria, id");
} else {
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE categoria = ?");
    $stmt->execute([$categoria]);
}
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Contar items carrito
$totalItems = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $totalItems += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DarrenMarket</title>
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
    <a href="index.php" class="<?= $categoria === 'todas' ? 'active' : '' ?>">Todas</a>
    <a href="index.php?categoria=Berserk" class="<?= $categoria === 'Berserk' ? 'active' : '' ?>">Berserk</a>
    <a href="index.php?categoria=Naruto" class="<?= $categoria === 'Naruto' ? 'active' : '' ?>">Naruto</a>
    <a href="admin.php"> Admin</a>
    <a href="carrito.php" class="cart-link"><?= $totalItems ?> En Carrito 🛒 </a>
</nav>

<?php if (isset($_GET['added'])): ?>
    <div class="mensaje-exito"> Carta añadida al carrito</div>
<?php endif; ?>

<main>
    <h2>
        <?php
        if ($categoria === 'todas') echo 'Todos los productos';
        else echo 'Colección ' . htmlspecialchars($categoria);
        ?>
    </h2>

    <div class="productos-grid">
        <?php foreach ($productos as $producto): ?>
            <div class="producto-card">
                <img src="<?= htmlspecialchars($producto['imagen']) ?>" 
                     alt="<?= htmlspecialchars($producto['nombre']) ?>">
                <div class="producto-info">
                    <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
                    <span class="categoria-badge"><?= htmlspecialchars($producto['categoria']) ?></span>
                    <p class="precio"><?= number_format($producto['precio'], 2) ?> €</p>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                        <button type="submit" class="btn-add"> Añadir al carrito </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>
</body>
</html>
