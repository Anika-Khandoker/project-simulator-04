

<?php

require_once 'models/CartModel.php';

function checkout($conn)
{
    if (!isset($_SESSION['user'])) {

        header('Location:index.php?page=login');
        exit;
    }

    $user_id = $_SESSION['user']['id'];

    $cartItems = getCartItems($conn, $user_id);

    require 'views/customer/checkout.php';
}
?>