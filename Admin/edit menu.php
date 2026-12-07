<?php
include "../koneksi.php";

$error = "";

// Ambil ID menu dari URL
$id_menu = (int) ($_GET["id"] ?? $_POST["id_menu"] ?? 0);

if ($id_menu <= 0) {
    die("ID menu tidak valid.");
}

// Ambil data menu
$query = "SELECT * FROM menu WHERE id_menu = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_menu);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$menu = mysqli_fetch_assoc($result);

if (!$menu) {
    die("Menu tidak ditemukan.");
}

// PROSES UPDATE
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_menu = trim($_POST["nama_menu"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);

    if ($nama_menu === "" || $harga <= 0) {
        $error = "Nama menu dan harga harus diisi dengan benar.";
    } else {

        $namaGambar = $menu["gambar"];
        $gambarBaru = false;

        // Periksa apakah admin memilih gambar baru
        if (isset($_FILES["gambar"]) && $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["gambar"]["error"] !== UPLOAD_ERR_OK) {
                $error = "Gagal mengunggah gambar.";
            } elseif ($_FILES["gambar"]["size"] > 5 * 1024 * 1024) {
                $error = "Ukuran gambar maksimal 5 MB.";
            } else {

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $_FILES["gambar"]["tmp_name"]);
                finfo_close($finfo);

                $formatGambar = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!isset($formatGambar[$mime])) {
                    $error = "Format gambar harus JPG, PNG, atau WEBP.";
                } else {
                    $namaGambar = uniqid("menu_", true) . "." . $formatGambar[$mime];
                    $lokasiGambar = "../images/" . $namaGambar;

                    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $lokasiGambar)) {
                        $gambarBaru = true;
                    } else {
                        $error = "Gagal menyimpan gambar.";
                    }
                }
            }
        }

        if ($error === "") {

            if ($gambarBaru) {
                $queryUpdate = "UPDATE menu
                                SET nama_menu = ?, harga = ?, gambar = ?
                                WHERE id_menu = ?";

                $stmtUpdate = mysqli_prepare($conn, $queryUpdate);
                mysqli_stmt_bind_param(
                    $stmtUpdate,
                    "sisi",
                    $nama_menu,
                    $harga,
                    $namaGambar,
                    $id_menu
                );
            } else {
                $queryUpdate = "UPDATE menu
                                SET nama_menu = ?, harga = ?
                                WHERE id_menu = ?";

                $stmtUpdate = mysqli_prepare($conn, $queryUpdate);
                mysqli_stmt_bind_param(
                    $stmtUpdate,
                    "sii",
                    $nama_menu,
                    $harga,
                    $id_menu
                );
            }

            if (mysqli_stmt_execute($stmtUpdate)) {

                // Hapus gambar lama jika gambar berhasil diganti
                if ($gambarBaru && !empty($menu["gambar"])) {
                    $gambarLama = "../images/" . basename($menu["gambar"]);

                    if (is_file($gambarLama)) {
                        unlink($gambarLama);
                    }
                }

                header("Location: kelola%20menu.php");
                exit;

            } else {

                // Hapus gambar baru jika update database gagal
                if ($gambarBaru && is_file($lokasiGambar)) {
                    unlink($lokasiGambar);
                }

                $error = "Gagal memperbarui menu: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Menu</title>

<style>
body{
    background:#f7f7f7;
    font-family:Arial;
}

.container{
    max-width:600px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

h1{
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin-top:8px;
    margin-bottom:18px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:14px;
    background:#4CAF50;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#388E3C;
}

a{
    display:block;
    margin-top:15px;
    text-align:center;
    text-decoration:none;
    color:#666;
}

.preview{
    width:150px;
    height:120px;
    object-fit:cover;
    border-radius:8px;
    display:block;
    margin:10px 0 18px;
}

.error{
    background:#ffe5e5;
    color:#c62828;
    padding:12px;
    border-radius:8px;
    margin-bottom:18px;
}
</style>
</head>

<body>

<div class="container">

<h1>Edit Menu</h1>

<?php if ($error !== ""): ?>
    <div class="error">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id_menu"
           value="<?php echo $id_menu; ?>">

    <label>Nama Menu</label>

    <input
        type="text"
        name="nama_menu"
        value="<?php echo htmlspecialchars($_POST["nama_menu"] ?? $menu["nama_menu"]); ?>"
        required
    >

    <label>Harga</label>

    <input
        type="number"
        name="harga"
        min="1"
        value="<?php echo htmlspecialchars($_POST["harga"] ?? $menu["harga"]); ?>"
        required
    >

    <label>Gambar Saat Ini</label>

    <?php if (!empty($menu["gambar"])): ?>
        <img
            class="preview"
            src="../images/<?php echo rawurlencode(basename($menu["gambar"])); ?>"
            alt="Gambar menu"
        >
    <?php else: ?>
        <p>Belum ada gambar.</p>
    <?php endif; ?>

    <label>Ganti Gambar (Opsional)</label>

    <input
        type="file"
        name="gambar"
        accept=".jpg,.jpeg,.png,.webp"
    >

    <button type="submit">
        Update Menu
    </button>

</form>

<a href="kelola%20menu.php">
    ← Kembali
</a>

</div>

</body>
</html>
