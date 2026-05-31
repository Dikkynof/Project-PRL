<?php
include '../config/koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

// simple (tanpa hashing dulu biar fokus fitur)
mysqli_query($conn, "
  INSERT INTO users (nama, email, password, role)
  VALUES ('$nama', '$email', '$password', '$role')
");

header("Location: ../index.php?page=admin-users&success=add");
