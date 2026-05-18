

<?php

function createOrder(
    $conn,
    $user_id,
    $total_amount,
    $shipping_address,
    $payment_method
) {

    $status = 'pending';

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO orders
        (
            user_id,
            total_amount,
            shipping_address,
            status,
            payment_method
        )
        VALUES(?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'idsss',
        $user_id,
        $total_amount,
        $shipping_address,
        $status,
        $payment_method
    );

    mysqli_stmt_execute($stmt);

    return mysqli_insert_id($conn);
}

function addOrderItem(
    $conn,
    $order_id,
    $medicine_id,
    $quantity,
    $unit_price
) {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO order_items
        (
            order_id,
            medicine_id,
            quantity,
            unit_price
        )
        VALUES(?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'iiid',
        $order_id,
        $medicine_id,
        $quantity,
        $unit_price
    );

    return mysqli_stmt_execute($stmt);
}

function getAllOrders($conn)
{
    $sql = "SELECT orders.*,
            users.name

            FROM orders

            JOIN users
            ON orders.user_id = users.id

            ORDER BY orders.id DESC";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

function updateOrderStatus(
    $conn,
    $id,
    $status
) {

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE orders
         SET status=?
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'si',
        $status,
        $id
    );

    return mysqli_stmt_execute($stmt);
}

function getPurchaseHistory($conn)
{
    $sql = "SELECT orders.*,
            users.name

            FROM orders

            JOIN users
            ON orders.user_id = users.id

            WHERE orders.status='accepted'

            ORDER BY orders.id DESC";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}
?>