<?php
session_start();
include '../config/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

$user = mysqli_fetch_assoc($q);

if ($user && $user['password'] == $password) {
    $_SESSION['user'] = $user;

    if ($user['role'] == 'admin') {
        header("Location: ../index.php?page=admin-dashboard");
    } else {
        header("Location: ../index.php?page=katalog");
    }
} else {
    echo "Login gagal";
}
