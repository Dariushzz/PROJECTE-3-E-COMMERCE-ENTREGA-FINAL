<?php
session_start();
require_once 'config.php';


// 1. Resumen general
$stmt = $pdo->query("SELECT COUNT(*) as total_pedidos, SUM(total) as ingresos_totales FROM pedidos");
$resumen = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Todos los pedidos 
$stmt = $pdo->query("SELECT * FROM pedidos ORDER BY fecha DESC");
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Productos mas vendidos
$stmt = $pdo->query("
    SELECT producto_nombre, SUM(cantidad) as total_vendido, SUM(precio * cantidad) as ingresos
    FROM pedido_items 
    GROUP BY producto_nombre 
    ORDER BY total_vendido DESC
");
$top_productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. Ventas por categoria
$stmt = $pdo->query("
    SELECT 
        CASE 
            WHEN producto_nombre LIKE '%Berserk%' OR producto_nombre LIKE '%Guts%' 
                 OR producto_nombre LIKE '%Casca%' OR producto_nombre LIKE '%Zodd%' 
                 OR producto_nombre LIKE '%Schierke%' THEN 'Berserk'
            ELSE 'Naruto'
        END as categoria,
        SUM(cantidad) as total_vendido,
        SUM(precio * cantidad) as ingresos
    FROM pedido_items
    GROUP BY categoria
");
$ventas_categoria = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - DarrenMarket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="header-content">
        <h1>🃏 DarrenMarket - Administración</h1>
        <p>Informe de ventas</p>
    </div>
</header>

<nav>
    <a href="index.php"> Volver a la tienda</a>
    <a href="admin.php" class="active">Informe de ventas</a>
</nav>

<main>
    <!-- RESUMEN GENERAL -->
    <h2>Resumen general</h2>
    <div class="admin-cards">
        <div class="admin-card">
            <h3>Total de pedidos</h3>
            <p class="admin-number"><?= $resumen['total_pedidos'] ?? 0 ?></p>
        </div>
        <div class="admin-card">
            <h3>Ingresos totales</h3>
            <p class="admin-number"><?= number_format($resumen['ingresos_totales'] ?? 0, 2) ?> €</p>
        </div>
    </div>

    <!-- VENTAS POR CATEGORÍA -->
    <?php if (!empty($ventas_categoria)): ?>
        <h2>Ventas por categoria</h2>
        <table class="carrito-table">
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Unidades vendidas</th>
                    <th>Ingresos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas_categoria as $cat): ?>
                    <tr>
                        <td><?= htmlspecialchars($cat['categoria']) ?></td>
                        <td><?= $cat['total_vendido'] ?></td>
                        <td><?= number_format($cat['ingresos'], 2) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <!-- PRODUCTOS MÁS VENDIDOS -->
    <?php if (!empty($top_productos)): ?>
        <h2>Productos más vendidos</h2>
        <table class="carrito-table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Unidades vendidas</th>
                    <th>Ingresos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($top_productos as $prod): ?>
                    <tr>
                        <td><?= htmlspecialchars($prod['producto_nombre']) ?></td>
                        <td><?= $prod['total_vendido'] ?></td>
                        <td><?= number_format($prod['ingresos'], 2) ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <h2>Historial de pedidos</h2>
    <?php if (empty($pedidos)): ?>
        <div class="carrito-vacio">
            <p>No hay pedidos todavía.</p>
        </div>
    <?php else: ?>
        <table class="carrito-table">
            <thead>
                <tr>
                    <th>Pedido #</th>
                    <th>Fecha</th>
                    <th>Subtotal</th>
                    <th>IVA</th>
                    <th>Total</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td>#<?= $pedido['id'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></td>
                        <td><?= number_format($pedido['subtotal'], 2) ?> €</td>
                        <td><?= number_format($pedido['iva'], 2) ?> €</td>
                        <td><strong><?= number_format($pedido['total'], 2) ?> €</strong></td>
                        <td>
                            <a href="detalle_pedido.php?id=<?= $pedido['id'] ?>" class="btn-detalle">Ver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<footer>
    <p> Dariush Lotfi - 2n DAW - Proyecto 3</p>
</footer>

</body>
</html>
