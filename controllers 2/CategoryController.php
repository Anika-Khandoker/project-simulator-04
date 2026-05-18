

<?php

require_once 'models/CategoryModel.php';

function categories($conn)
{
    if ($_SESSION['user']['role'] !== 'admin') {

        header('Location:index.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name']);

        $type = trim($_POST['category_type']);

        if (!empty($name)) {

            addCategory($conn, $name, $type);
        }
    }

    if (isset($_GET['delete'])) {

        $id = intval($_GET['delete']);

        deleteCategory($conn, $id);
    }

    $categories = getCategories($conn);

    require 'views/admin/categories.php';
}
?>