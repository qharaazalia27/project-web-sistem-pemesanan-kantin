<?php
session_start();
include "../koneksi.php";

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

$query = "SELECT * FROM admin WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);

if ($admin && password_verify($password, $admin["password"])) {
    $_SESSION["id_admin"] = $admin["id_admin"];
    $_SESSION["nama_admin"] = $admin["nama_admin"];

    header("Location: /canteengo/Admin/dashboard_admin.php");
    exit;
} else {
    echo "<script>
        alert('Username atau password salah!');
        window.location.href = 'login.html';
    </script>";
}
?>
