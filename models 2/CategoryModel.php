

<?php

function getCategories($conn)
{
    $result = mysqli_query(
        $conn,
        "SELECT * FROM categories
         ORDER BY id DESC"
    );

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

function addCategory(
    $conn,
    $name,
    $type
) {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO categories
        (name, category_type)
        VALUES(?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'ss',
        $name,
        $type
    );

    return mysqli_stmt_execute($stmt);
}

function deleteCategory($conn, $id)
{
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM categories
         WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, 'i', $id);

    return mysqli_stmt_execute($stmt);
}
?>