

<?php

require_once 'models/OrderModel.php';

function orders($conn)
{
    if ($_SESSION['user']['role'] !== 'admin') {

        header('Location:index.php');
        exit;
    }

    $orders = getAllOrders($conn);

    require 'views/admin/orders.php';
}

function history($conn)
{
    if ($_SESSION['user']['role'] !== 'admin') {

        header('Location:index.php');
        exit;
    }

    $history = getPurchaseHistory($conn);

    require 'views/admin/history.php';
}
?>