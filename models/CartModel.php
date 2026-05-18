

<?php

function addToCart(
    $conn,
    $user_id,
    $medicine_id,
    $quantity
) {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO cart
        (user_id, medicine_id, quantity)
        VALUES(?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'iii',
        $user_id,
        $medicine_id,
        $quantity
    );

    return mysqli_stmt_execute($stmt);
}

function getCartItems($conn, $user_id)
{
    $stmt = mysqli_prepare(
        $conn,
        "SELECT cart.*,
        medicines.name,
        medicines.price,
        medicines.vendor_name

        FROM cart

        JOIN medicines
        ON cart.medicine_id = medicines.id

        WHERE cart.user_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $user_id
    );

    mysqli_stmt_execute($stmt);

    return mysqli_fetch_all(
        mysqli_stmt_get_result($stmt),
        MYSQLI_ASSOC
    );
}

function updateCartQuantity(
    $conn,
    $cart_id,
    $quantity
) {

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE cart
         SET quantity=?
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ii',
        $quantity,
        $cart_id
    );

    return mysqli_stmt_execute($stmt);
}

function removeCartItem($conn, $cart_id)
{
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM cart
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $cart_id
    );

    return mysqli_stmt_execute($stmt);
}

function clearCart($conn, $user_id)
{
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM cart
         WHERE user_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'i',
        $user_id
    );

    return mysqli_stmt_execute($stmt);
}
?>