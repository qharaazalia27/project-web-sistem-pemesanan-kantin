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
?>