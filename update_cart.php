<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['action'])) {
    $id = (int) $_POST['id'];
    $action = $_POST['action'];

    if (isset($_SESSION['carrito'][$id])) {
        if ($action === 'increase') {
            $_SESSION['carrito'][$id]['cantidad']++;
        } elseif ($action === 'decrease') {
            $_SESSION['carrito'][$id]['cantidad']--;
            if ($_SESSION['carrito'][$id]['cantidad'] <= 0) {
                unset($_SESSION['carrito'][$id]);
            }
        }
    }
}
header("Location: carrito.php");
exit;
?>
