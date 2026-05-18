

<?php

require_once 'models/MedicineModel.php';
require_once 'models/CategoryModel.php';

function home($conn)
{
    $medicines = getAllMedicines($conn);

    $categories = getCategories($conn);

    require 'views/home/home.php';
}
?>