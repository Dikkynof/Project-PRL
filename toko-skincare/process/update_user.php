<?php
include '../config/koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$role = $_POST['role'];

mysqli_query($conn, "UPDATE users SET nama='$nama', email='$email', role='$role' WHERE id_user='$id'");

header("Location: ../index.php?page=admin-users");
