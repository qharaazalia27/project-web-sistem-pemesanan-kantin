<?php
$host = "localhost";
$user = "root";
$password = "123456";
$database = "db_kantin";
$port = 3308;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$host = "localhost";
$user = "root";
$password = "";
$database = "db_kantin";
$port = 3308;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
