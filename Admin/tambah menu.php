<?php
include "../koneksi.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
<<<<<<< HEAD
   
=======

>>>>>>> 225a3ee47b3f5a82b22f6bd26b0842dfd53db4c9
    $nama_menu = trim($_POST["nama_menu"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);

    if ($nama_menu === "" || $harga <= 0) {
        $error = "Nama menu dan harga harus diisi dengan benar.";
    } elseif (!isset($_FILES["gambar"]) || $_FILES["gambar"]["error"] !== UPLOAD_ERR_OK) {
        $error = "Gambar menu wajib dipilih.";
    } elseif ($_FILES["gambar"]["size"] > 5 * 1024 * 1024) {
        $error = "Ukuran gambar maksimal 5 MB.";
    } else {

        // Periksa tipe file gambar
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

            // Simpan gambar ke folder images
            $namaGambar = uniqid("menu_", true) . "." . $formatGambar[$mime];
            $lokasiGambar = "../images/" . $namaGambar;

            if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $lokasiGambar)) {
                $error = "Gagal mengunggah gambar.";
            } else {

                // Masukkan data menu ke database
                $query = "INSERT INTO menu (nama_menu, harga, gambar, stok, status)
                          VALUES (?, ?, ?, 0, 'tersedia')";

                $stmt = mysqli_prepare($conn, $query);

                mysqli_stmt_bind_param(
                    $stmt,
                    "sis",
                    $nama_menu,
                    $harga,
                    $namaGambar
                );

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: kelola%20menu.php");
                    exit;
                } else {
                    // Hapus gambar jika penyimpanan database gagal
                    if (file_exists($lokasiGambar)) {
                        unlink($lokasiGambar);
                    }

                    $error = "Gagal menyimpan menu: " . mysqli_error($conn);
                }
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
<title>Tambah Menu</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f7f7f7;
}

.container{
    width:90%;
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
    background:#f47721;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#df6818;
}

a{
    display:block;
    margin-top:15px;
    text-align:center;
    text-decoration:none;
    color:#666;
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

<h1>Tambah Menu</h1>

<?php if ($error !== ""): ?>
    <div class="error">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Menu</label>
    <input
        type="text"
        name="nama_menu"
        placeholder="Contoh: Ayam Geprek"
        value="<?php echo htmlspecialchars($_POST["nama_menu"] ?? ""); ?>"
        required
    >

    <label>Harga</label>
    <input
        type="number"
        name="harga"
        placeholder="15000"
        min="1"
        value="<?php echo htmlspecialchars($_POST["harga"] ?? ""); ?>"
        required
    >

    <label>Gambar Menu</label>
    <input
        type="file"
        name="gambar"
        accept=".jpg,.jpeg,.png,.webp"
        required
    >

    <button type="submit" name="simpan">
        Simpan Menu
    </button>

</form>

<a href="kelola%20menu.php">
← Kembali
</a>

</div>

</body>
</html>
