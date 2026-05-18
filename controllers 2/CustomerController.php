

<?php

require_once 'models/UserModel.php';

function customers($conn)
{
    if ($_SESSION['user']['role'] !== 'admin') {

        header('Location:index.php');
        exit;
    }

    if (isset($_GET['delete'])) {

        $id = intval($_GET['delete']);

        deleteCustomer($conn, $id);
    }

    $customers = getCustomers($conn);

    require 'views/admin/customers.php';
}
?>