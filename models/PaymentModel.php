
<?php

function createPayment(
    $conn,
    $order_id,
    $amount,
    $payment_method,
    $transaction_id
) {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO payments
        (
            order_id,
            amount,
            payment_method,
            transaction_id
        )
        VALUES(?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'idss',
        $order_id,
        $amount,
        $payment_method,
        $transaction_id
    );

    return mysqli_stmt_execute($stmt);
}
?>