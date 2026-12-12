
<?php
$host = "localhost";
$user = "root";
$database = "db_kantin";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Laptop kamu: password 123456
    $conn = mysqli_connect(
        $host,
        $user,
        "123456",
        $database,
        3308
    );

} catch (mysqli_sql_exception $e) {

    try {
        // Laptop teman: tanpa password
        $conn = mysqli_connect(
            $host,
            $user,
            "",
            $database,
            3308
        );

    } catch (mysqli_sql_exception $e2) {
        die("Koneksi database gagal: " . $e2->getMessage());
    }
}
