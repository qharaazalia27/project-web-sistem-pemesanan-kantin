<?php
include "../koneksi.php";

// TOTAL PESANAN
$queryPesanan = mysqli_query($conn, "
    SELECT COUNT(*) AS total_pesanan
    FROM pesanan
");

$dataPesanan = mysqli_fetch_assoc($queryPesanan);
$totalPesanan = $dataPesanan["total_pesanan"] ?? 0;


// TOTAL PENDAPATAN
// Hanya menghitung pesanan yang sudah selesai
$queryPendapatan = mysqli_query($conn, "
    SELECT SUM(total) AS total_pendapatan
    FROM pesanan
    WHERE status = 'selesai'
");

$dataPendapatan = mysqli_fetch_assoc($queryPendapatan);
$totalPendapatan = $dataPendapatan["total_pendapatan"] ?? 0;


// MENU TERSEDIA
$queryMenu = mysqli_query($conn, "
    SELECT COUNT(*) AS total_menu
    FROM menu
    WHERE stok > 0
");

$dataMenu = mysqli_fetch_assoc($queryMenu);
$totalMenu = $dataMenu["total_menu"] ?? 0;


// PESANAN TERBARU
$queryTerbaru = mysqli_query($conn, "
    SELECT
        p.id_pesanan,
        p.nama_pembeli,
        p.total,
        p.status,
        GROUP_CONCAT(
            CONCAT(dp.nama_menu, ' (', dp.jumlah, 'x)')
            ORDER BY dp.id_detail
            SEPARATOR ', '
        ) AS menu_dipesan
    FROM pesanan p
    LEFT JOIN detail_pesanan dp
        ON p.id_pesanan = dp.id_pesanan
    GROUP BY
        p.id_pesanan,
        p.nama_pembeli,
        p.total,
        p.status,
        p.tanggal_pesanan
    ORDER BY p.tanggal_pesanan DESC
    LIMIT 5
");

if (!$queryPesanan || !$queryPendapatan || !$queryMenu || !$queryTerbaru) {
    die("Gagal mengambil data dashboard: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin - Canteen Go</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f7f7f7;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: white;
    position: fixed;
    left: 0;
    top: 0;
    padding: 25px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.05);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 40px;
}

.orange {
    color: #f47721;
}

.menu a {
    display: block;
    text-decoration: none;
    color: #333;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.menu a:hover {
    background: #fff0e5;
    color: #f47721;
}

.main {
    margin-left: 270px;
    padding: 30px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    font-size: 32px;
    margin-bottom: 8px;
}

.cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    background: white;
    width: 250px;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.card h2 {
    color: #f47721;
    margin-bottom: 10px;
}

/* TABLE */
.table-box {
    background: white;
    margin-top: 30px;
    padding: 20px;
    border-radius: 15px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 600px;
    border-collapse: collapse;
}

table th {
    background: #f47721;
    color: white;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 13px;
}

.menunggu {
    background: #fff3cd;
    color: #856404;
}

.diproses {
    background: #cce5ff;
    color: #004085;
}

.selesai {
    background: #d4edda;
    color: green;
}

.dibatalkan {
    background: #f8d7da;
    color: #721c24;
}

.kosong {
    text-align: center;
    padding: 20px;
    color: #777;
}

@media (max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .card {
        width: 100%;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        🍴 <span class="orange">Canteen</span> Go
    </div>

    <div class="menu">

        <a href="dashboard%20admin.php">
            🏠 Dashboard
        </a>

        <a href="kelola%20menu.php">
            🍽 Kelola Menu
        </a>

        <a href="data%20pesanan.php">
            📦 Pesanan
        </a>

        <a href="login.html">
            🚪 Logout
        </a>

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di sistem kantin.</p>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h2>
                <?php echo number_format($totalPesanan, 0, ",", "."); ?>
            </h2>
            <p>Total Pesanan</p>
        </div>

        <div class="card">
            <h2>
                Rp <?php echo number_format($totalPendapatan, 0, ",", "."); ?>
            </h2>
            <p>Total Pendapatan</p>
        </div>

        <div class="card">
            <h2>
                <?php echo number_format($totalMenu, 0, ",", "."); ?>
            </h2>
            <p>Menu Tersedia</p>
        </div>

    </div>

    <!-- PESANAN TERBARU -->
    <div class="table-box">

        <h2>Pesanan Terbaru</h2>

        <br>

        <div class="table-wrapper">

        <table>

            <tr>
                <th>Nama</th>
                <th>Menu</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php if (mysqli_num_rows($queryTerbaru) > 0): ?>

                <?php while ($pesanan = mysqli_fetch_assoc($queryTerbaru)): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($pesanan["nama_pembeli"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($pesanan["menu_dipesan"] ?? "-"); ?>
                        </td>

                        <td>
                            Rp <?php echo number_format($pesanan["total"], 0, ",", "."); ?>
                        </td>

                        <td>
                            <span class="status <?php echo htmlspecialchars($pesanan["status"]); ?>">
                                <?php echo ucfirst(htmlspecialchars($pesanan["status"])); ?>
                            </span>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4" class="kosong">
                        Belum ada pesanan masuk.
                    </td>
                </tr>

            <?php endif; ?>

        </table>

        </div>

    </div>

</div>

</body>
</html>
