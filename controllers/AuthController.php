

<?php

require_once 'models/UserModel.php';

function register($conn)
{
    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $role = trim($_POST['role']);
        $address = trim($_POST['address']);
        $phone = trim($_POST['phone']);

        if (
            empty($name) ||
            empty($email) ||
            empty($password)
        ) {
            $error = 'All required fields are mandatory.';
        }

        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email.';
        }

        elseif (strlen($password) < 8) {
            $error = 'Password must be minimum 8 characters.';
        }

        elseif (getUserByEmail($conn, $email)) {
            $error = 'Email already exists.';
        }

        else {

            $result = createUser(
                $conn,
                $name,
                $email,
                $password,
                $role,
                $address,
                $phone
            );

            if ($result) {
                $success = 'Registration successful.';
            } else {
                $error = 'Registration failed.';
            }
        }
    }

    require 'views/auth/register.php';
}

function login($conn)
{
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $user = getUserByEmail($conn, $email);

        if (
            $user &&
            password_verify($password, $user['password_hash'])
        ) {

            $_SESSION['user'] = $user;

            if ($user['role'] === 'admin') {

                header('Location: index.php?page=admin-dashboard');

            } else {

                header('Location: index.php');

            }

            exit;

        } else {

            $error = 'Invalid email or password.';
        }
    }

    require 'views/auth/login.php';
}
?>