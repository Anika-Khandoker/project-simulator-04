<?php

session_start();

require_once '../config/database.php';

require_once '../models/MedicineModel.php';

header('Content-Type: application/json');

$q = trim($_GET['q'] ?? '');

$vendor = trim($_GET['vendor'] ?? '');

$genre = trim($_GET['genre'] ?? '');

$data = searchMedicines(
    $conn,
    $q,
    $vendor,
    $genre
);

echo json_encode($data);
?>