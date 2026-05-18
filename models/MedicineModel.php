

<?php

function getAllMedicines($conn)
{
    $sql = "SELECT medicines.*,
            categories.name AS category_name
            FROM medicines
            LEFT JOIN categories
            ON medicines.category_id = categories.id
            ORDER BY medicines.id DESC";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_all(
        $result,
        MYSQLI_ASSOC
    );
}

function addMedicine(
    $conn,
    $name,
    $category_id,
    $vendor_name,
    $price,
    $availability,
    $description,
    $image
) {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO medicines
        (
            name,
            category_id,
            vendor_name,
            price,
            availability,
            description,
            image_path
        )
        VALUES(?,?,?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sisdiss',
        $name,
        $category_id,
        $vendor_name,
        $price,
        $availability,
        $description,
        $image
    );

    return mysqli_stmt_execute($stmt);
}

function deleteMedicine($conn, $id)
{
    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM medicines
         WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, 'i', $id);

    return mysqli_stmt_execute($stmt);
}

function searchMedicines(
    $conn,
    $q = '',
    $vendor = '',
    $genre = ''
) {

    $q = '%' . $q . '%';
    $vendor = '%' . $vendor . '%';
    $genre = '%' . $genre . '%';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT medicines.*,
        categories.name AS category_name

        FROM medicines

        LEFT JOIN categories
        ON medicines.category_id = categories.id

        WHERE medicines.name LIKE ?
        AND medicines.vendor_name LIKE ?
        AND categories.name LIKE ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        'sss',
        $q,
        $vendor,
        $genre
    );

    mysqli_stmt_execute($stmt);

    return mysqli_fetch_all(
        mysqli_stmt_get_result($stmt),
        MYSQLI_ASSOC
    );
}
?>