<?php
session_start();
require '../db.php';

$action = $_POST['action'] ?? '';
$id     = intval($_POST['id'] ?? 0);

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($action === 'add' && $id > 0) {
    $stmt = $pdo->prepare('SELECT id, name, price, image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'id'    => $product['id'],
                'name'  => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty'   => 1,
            ];
        }
    }
}

if ($action === 'update' && $id > 0) {
    $qty = intval($_POST['qty'] ?? 1);
    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
}

if ($action === 'remove' && $id > 0) {
    unset($_SESSION['cart'][$id]);
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
}

// Return JSON for AJAX calls
if (!empty($_POST['ajax'])) {
    $count = array_sum(array_column($_SESSION['cart'], 'qty'));
    echo json_encode(['count' => $count]);
    exit;
}

header('Location: cart.php');
exit;
