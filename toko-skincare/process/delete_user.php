<?php
include '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
