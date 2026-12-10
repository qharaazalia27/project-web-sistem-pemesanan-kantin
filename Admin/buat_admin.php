<?php
include "../koneksi.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama = "Administrator";

$query = "INSERT INTO admin (username, password, nama_admin)
          VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $password, $nama);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun Admin berhasil dibuat!";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>
