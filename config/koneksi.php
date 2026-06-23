<?php
$conn = mysqli_connect("localhost", "root", "", "project_rbac");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>