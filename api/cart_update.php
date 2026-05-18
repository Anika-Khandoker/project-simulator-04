<?php

session_start();

require_once '../config/database.php';

require_once '../models/CartModel.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {

    echo json_encode([
        'success' => false
    ]);

    exit;
}

$cart_id = intval(
    $_POST['cart_id'] ?? 0
);

$quantity = intval(
    $_POST['quantity'] ?? 1
);

if ($cart_id <= 0 || $quantity <= 0) {

    echo json_encode([
        'success' => false
    ]);

    exit;
}

$result = updateCartQuantity(
    $conn,
    $cart_id,
    $quantity
);

echo json_encode([
    'success' => $result
]);
?>