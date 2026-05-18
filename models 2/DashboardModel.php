

<?php

function totalMedicines($conn)
{
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM medicines"
    );

    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}

function totalCategories($conn)
{
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM categories"
    );

    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}

function totalCustomers($conn)
{
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM users
         WHERE role='customer'"
    );

    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}

function pendingOrders($conn)
{
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM orders
         WHERE status='pending'"
    );

    $row = mysqli_fetch_assoc($result);

    return $row['total'];
}
?>