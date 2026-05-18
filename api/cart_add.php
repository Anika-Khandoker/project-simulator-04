<?php

session_start();

require_once '../config/database.php';

require_once '../models/CartModel.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {

    echo json_encode([
        'success' => false,
        'message' => 'Login required.'
    ]);

    exit;
}

$user_id = $_SESSION['user']['id'];

$medicine_id = intval(
    $_POST['medicine_id'] ?? 0
);

$quantity = intval(
    $_POST['quantity'] ?? 1
);

if ($medicine_id <= 0 || $quantity <= 0) {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request.'
    ]);

    exit;
}

$result = addToCart(
    $conn,
    $user_id,
    $medicine_id,
    $quantity
);

echo json_encode([
    'success' => $result
]);
?>