<?php
session_start();
require_once 'config.php';
require_once 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_51T4OtSKABAkujOE8vbkG9aC3nQyozxVMXwMQa4PTpYOgQB2FfrvBrwR3AbILFHvc1ccAYhJFgfpG0UgUVqe5vEur00QkCEuBU4');

if (empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}

$line_items = [];
foreach ($_SESSION['carrito'] as $item) {
    $line_items[] = [
        'price_data' => [
            'currency' => 'eur',
            'product_data' => [
                'name' => $item['nombre'],
            ],
            'unit_amount' => round($item['precio'] * 100),
        ],
        'quantity' => $item['cantidad'],
    ];
}

try {
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => $line_items,
        'mode' => 'payment',
        'success_url' => 'http://localhost/ecommerce-cartas/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url'  => 'http://localhost/ecommerce-cartas/cancel.php',
    ]);

    $_SESSION['stripe_session_id'] = $checkout_session->id;

    header("Location: " . $checkout_session->url);
    exit;

} catch (Exception $e) {
    echo "Error al conectar con Stripe: " . $e->getMessage();
}
?>
