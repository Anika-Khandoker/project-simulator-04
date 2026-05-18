

<?php

require_once 'models/MedicineModel.php';
require_once 'models/CartModel.php';
require_once 'models/OrderModel.php';

function medicineSearchAjax($conn)
{
    header('Content-Type: application/json');

    $q = trim($_GET['q'] ?? '');

    $vendor = trim($_GET['vendor'] ?? '');

    $genre = trim($_GET['genre'] ?? '');

    $data = searchMedicines(
        $conn,
        $q,
        $vendor,
        $genre
    );

    echo json_encode($data);
}

function cartAddAjax($conn)
{
    header('Content-Type: application/json');

    if (!isset($_SESSION['user'])) {

        echo json_encode([
            'success' => false
        ]);

        exit;
    }

    $medicine_id = intval($_POST['medicine_id']);

    $quantity = intval($_POST['quantity']);

    $user_id = $_SESSION['user']['id'];

    $result = addToCart(
        $conn,
        $user_id,
        $medicine_id,
        $quantity
    );

    echo json_encode([
        'success' => $result
    ]);
}

function orderStatusAjax($conn)
{
    header('Content-Type: application/json');

    $id = intval($_POST['id']);

    $status = trim($_POST['status']);

    $result = updateOrderStatus(
        $conn,
        $id,
        $status
    );

    echo json_encode([
        'success' => $result
    ]);
}
?>