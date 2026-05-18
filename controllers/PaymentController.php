

<?php

require_once 'models/OrderModel.php';

function payment($conn)
{
    if (!isset($_SESSION['user'])) {

        header('Location:index.php?page=login');
        exit;
    }

    require 'views/customer/payment.php';
}
?>