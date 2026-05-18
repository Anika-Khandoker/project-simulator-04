

<?php

function createUser(
    $conn,
    $name,
    $email,
    $password,
    $role,
    $address,
    $phone
) {

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users
        (name,email,password_hash,role,address,phone)
        VALUES(?,?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ssssss',
        $name,
        $email,
        $hash,
        $role,
        $address,
        $phone
    );

    return mysqli_stmt_execute($stmt);
}

function getUserByEmail($conn, $email)
{
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE email=?"
    );

    mysqli_stmt_bind_param($stmt, 's', $email);

    mysqli_stmt_execute($stmt);

    return mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    );
}

function getCustomers($conn)
{
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM users
         WHERE role='customer'"
    );

    mysqli_stmt_execute($stmt);

    return mysqli_fetch_all(
        mysqli_stmt_get_result($stmt),
        MYSQLI_ASSOC
    );
}

function deleteCustomer($conn, $id)
{
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM users WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, 'i', $id);

    return mysqli_stmt_execute($stmt);
}
?>