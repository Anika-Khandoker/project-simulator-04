<?php

session_start();

require_once '../config/database.php';

require_once '../models/OrderModel.php';

header('Content-Type: application/json');

if (
    !isset($_SESSION['user']) ||

    $_SESSION['user']['role'] !== 'admin'
) {

    echo json_encode([
        'success' => false
    ]);

    exit;
}

$id = intval($_POST['id'] ?? 0);

$status = trim($_POST['status'] ?? '');

$allowed = [
    'accepted',
    'rejected'
];

if (
    $id <= 0 ||

    !in_array($status, $allowed)
) {

    echo json_encode([
        'success' => false
    ]);

    exit;
}

$result = updateOrderStatus(
    $conn,
    $id,
    $status
);

echo json_encode([
    'success' => $result
]);
?>