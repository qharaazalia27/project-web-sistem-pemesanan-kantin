<?php
$host = "localhost";
$user = "root";
$database = "db_kantin";

try {
    $conn = mysqli_connect($host, $user, "", $database, 3308);
} catch (mysqli_sql_exception $e) {
    try {
        $conn = mysqli_connect($host, $user, "123456", $database, 3306);
    } catch (mysqli_sql_exception $e2) {
        die("Koneksi database gagal: " . $e2->getMessage());
    }
}
<<<<<<< HEAD
?>
=======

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
>>>>>>> ba1d6f6a334cef70b134df03ce2bc7d7eb620f96
