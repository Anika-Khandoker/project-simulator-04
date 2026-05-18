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

if ($cart_id <= 0) {

    echo json_encode([
        'success' => false
    ]);

    exit;
}

$result = removeCartItem(
    $conn,
    $cart_id
);

echo json_encode([
    'success' => $result
]);
?>