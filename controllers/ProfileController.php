

<?php

require_once 'models/UserModel.php';

function profile($conn)
{
    if (!isset($_SESSION['user'])) {

        header('Location:index.php?page=login');
        exit;
    }

    $user = $_SESSION['user'];

    $success = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);

        $id = $user['id'];

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE users
             SET name=?, email=?, address=?, phone=?
             WHERE id=?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            'ssssi',
            $name,
            $email,
            $address,
            $phone,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['address'] = $address;
            $_SESSION['user']['phone'] = $phone;

            $success = 'Profile updated successfully.';

        } else {

            $error = 'Profile update failed.';
        }
    }

    require 'views/auth/profile.php';
}
?>