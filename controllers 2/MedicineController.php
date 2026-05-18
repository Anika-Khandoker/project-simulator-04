

<?php

require_once 'models/MedicineModel.php';
require_once 'models/CategoryModel.php';

function medicines($conn)
{
    if ($_SESSION['user']['role'] !== 'admin') {

        header('Location:index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name']);

        $category_id = intval($_POST['category_id']);

        $vendor_name = trim($_POST['vendor_name']);

        $price = floatval($_POST['price']);

        $availability = intval($_POST['availability']);

        $description = trim($_POST['description']);

        $image = '';

        if (!empty($_FILES['image']['name'])) {

            $image = time() . '_' . $_FILES['image']['name'];

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                'uploads/medicines/' . $image
            );
        }

        addMedicine(
            $conn,
            $name,
            $category_id,
            $vendor_name,
            $price,
            $availability,
            $description,
            $image
        );
    }

    if (isset($_GET['delete'])) {

        $id = intval($_GET['delete']);

        deleteMedicine($conn, $id);
    }

    $medicines = getAllMedicines($conn);

    $categories = getCategories($conn);

    require 'views/admin/medicines.php';
}
?>