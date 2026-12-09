<?php
$conn = mysqli_connect(
    "192.168.1.10",
    "root",
    "",
    "db_kantin",
    3306
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>