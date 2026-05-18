

<?php

require_once 'models/DashboardModel.php';

function dashboard($conn)
{
    if (
        !isset($_SESSION['user']) ||
        $_SESSION['user']['role'] !== 'admin'
    ) {

        header('Location:index.php?page=login');
        exit;
    }

    $totalMedicines = totalMedicines($conn);

    $totalCategories = totalCategories($conn);

    $totalCustomers = totalCustomers($conn);

    $pendingOrders = pendingOrders($conn);

    require 'views/admin/dashboard.php';
}
?>