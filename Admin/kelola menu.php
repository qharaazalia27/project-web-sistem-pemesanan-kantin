<?php
include "../koneksi.php";

// PROSES HAPUS MENU
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus"])) {
    $id_menu = (int) $_POST["id_menu"];

    $queryHapus = "DELETE FROM menu WHERE id_menu = ?";
    $stmtHapus = mysqli_prepare($conn, $queryHapus);

    mysqli_stmt_bind_param($stmtHapus, "i", $id_menu);
    mysqli_stmt_execute($stmtHapus);

    header("Location: kelola%20menu.php");
    exit;
}

// AMBIL DATA MENU DARI DATABASE
$query = "SELECT * FROM menu ORDER BY id_menu DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Menu - Canteen Go</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f7f7f7;
}

/* HEADER */
.header{
    background:white;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo{
    font-size:24px;
    font-weight:bold;
}

.orange{
    color:#f47721;
}

.back-btn{
    text-decoration:none;
    color:white;
    background:#f47721;
    padding:10px 18px;
    border-radius:8px;
}

/* CONTENT */
.container{
    width:90%;
    max-width:1100px;
    margin:30px auto;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    gap:15px;
}

.tambah{
    background:#f47721;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:8px;
}

/* CARD */
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:15px;
    padding:15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

.card h3{
    margin-top:15px;
}

.harga{
    color:#f47721;
    font-weight:bold;
    margin-top:10px;
    margin-bottom:10px;
}

.status{
    font-size:13px;
    margin-bottom:15px;
    color:#555;
}

.action{
    display:flex;
    gap:10px;
}

.edit{
    flex:1;
    background:#4CAF50;
    color:white;
    border:none;
    padding:10px;
    border-radius:8px;
    cursor:pointer;
    text-decoration:none;
    text-align:center;
}

.hapus{
    flex:1;
    background:#e53935;
    color:white;
    border:none;
    padding:10px;
    border-radius:8px;
    cursor:pointer;
}

.kosong{
    background:white;
    padding:30px;
    border-radius:12px;
    text-align:center;
    color:#777;
}
</style>
</head>

<body>

<div class="header">

    <div class="logo">
        🍴 <span class="orange">Canteen</span> Go
    </div>

    <a href="dashboard%20admin.html" class="back-btn">
        ← Dashboard
    </a>

</div>

<div class="container">

    <div class="top">

        <h1>Kelola Menu</h1>

        <a href="tambah%20menu.html" class="tambah">
            + Tambah Menu
        </a>

    </div>

    <div class="menu-grid">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($menu = mysqli_fetch_assoc($result)): ?>

                <div class="card">

                    <?php
                    $gambar = !empty($menu["gambar"])
                        ? "../images/" . rawurlencode(basename($menu["gambar"]))
                        : "";
                    ?>

                    <?php if ($gambar): ?>
                        <img
                            src="<?php echo htmlspecialchars($gambar); ?>"
                            alt="<?php echo htmlspecialchars($menu["nama_menu"]); ?>"
                        >
                    <?php else: ?>
                        <div style="height:180px; display:flex; align-items:center; justify-content:center; background:#eee; border-radius:10px;">
                            Gambar belum tersedia
                        </div>
                    <?php endif; ?>

                    <h3>
                        <?php echo htmlspecialchars($menu["nama_menu"]); ?>
                    </h3>

                    <p class="harga">
                        Rp <?php echo number_format($menu["harga"], 0, ",", "."); ?>
                    </p>

                    <p class="status">
                        Stok: <?php echo (int)$menu["stok"]; ?>
                        |
                        Status: <?php echo htmlspecialchars($menu["status"]); ?>
                    </p>

                    <div class="action">

                        <a
                            href="edit%20menu.php?id=<?php echo (int)$menu["id_menu"]; ?>"
                            class="edit"
                        >
                            Edit
                        </a>

                        <form method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');" style="flex:1;">
                            <input
                                type="hidden"
                                name="id_menu"
                                value="<?php echo (int)$menu["id_menu"]; ?>"
                            >

                            <button
                                type="submit"
                                name="hapus"
                                class="hapus"
                                style="width:100%;"
                            >
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="kosong">
                <h3>Belum ada menu</h3>
                <p>Silakan tambahkan menu terlebih dahulu.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
