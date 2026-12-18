<?php
include "../koneksi.php";

$pesanAksi = "";

// PROSES UPDATE STATUS PESANAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $id_pesanan = (int) ($_POST["id_pesanan"] ?? 0);
    $status = $_POST["status"] ?? "";

    $statusValid = ["menunggu", "diproses", "selesai", "dibatalkan"];

    if ($id_pesanan > 0 && in_array($status, $statusValid, true)) {

        $queryUpdate = "UPDATE pesanan SET status = ? WHERE id_pesanan = ?";
        $stmtUpdate = mysqli_prepare($conn, $queryUpdate);

        mysqli_stmt_bind_param($stmtUpdate, "si", $status, $id_pesanan);
        mysqli_stmt_execute($stmtUpdate);
        mysqli_stmt_close($stmtUpdate);
    }

    header("Location: data%20pesanan.php");
    exit;
}

// PROSES HAPUS PESANAN
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["hapus_pesanan"])) {

    $id_pesanan = (int) ($_POST["id_pesanan"] ?? 0);

    if ($id_pesanan > 0) {

        mysqli_begin_transaction($conn);

        try {

            // Hapus detail pesanan terlebih dahulu
            $queryDetail = "DELETE FROM detail_pesanan WHERE id_pesanan = ?";
            $stmtDetail = mysqli_prepare($conn, $queryDetail);

            mysqli_stmt_bind_param($stmtDetail, "i", $id_pesanan);
            mysqli_stmt_execute($stmtDetail);
            mysqli_stmt_close($stmtDetail);

            // Hapus pesanan hanya jika statusnya selesai
            $queryPesanan = "DELETE FROM pesanan
                             WHERE id_pesanan = ? AND status = 'selesai'";

            $stmtPesanan = mysqli_prepare($conn, $queryPesanan);

            mysqli_stmt_bind_param($stmtPesanan, "i", $id_pesanan);
            mysqli_stmt_execute($stmtPesanan);

            if (mysqli_stmt_affected_rows($stmtPesanan) !== 1) {
                throw new Exception("Pesanan belum selesai atau tidak ditemukan.");
            }

            mysqli_stmt_close($stmtPesanan);

            mysqli_commit($conn);

            header("Location: data%20pesanan.php?hapus=berhasil");
            exit;

        } catch (Throwable $e) {

            mysqli_rollback($conn);
            $pesanAksi = "Gagal menghapus pesanan: " . $e->getMessage();
        }
    }
}

// AMBIL DATA PESANAN DAN DETAIL MENU
$query = "
    SELECT
        p.id_pesanan,
        p.nama_pembeli,
        p.catatan,
        p.total,
        p.status,
        p.tanggal_pesanan,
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
        p.catatan,
        p.total,
        p.status,
        p.tanggal_pesanan
    ORDER BY p.tanggal_pesanan DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data pesanan: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pesanan - Canteen Go</title>

<style>
body {
    background: #f7f7f7;
    font-family: Arial, sans-serif;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
}

h1 {
    margin-bottom: 20px;
}

.back {
    display: inline-block;
    margin-bottom: 20px;
    text-decoration: none;
    color: #f47721;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
    background: white;
    border-collapse: collapse;
    border-radius: 15px;
    overflow: hidden;
}

th {
    background: #f47721;
    color: white;
    padding: 15px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    text-align: center;
}

.status {
    display: inline-block;
    padding: 6px 10px;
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

select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

button {
    background: #f47721;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 5px;
}

button:hover {
    background: #df6818;
}

button.hapus {
    background: #e53935;
}

button.hapus:hover {
    background: #c62828;
}

.kosong {
    background: white;
    padding: 30px;
    text-align: center;
    border-radius: 12px;
    color: #777;
}

.pesan {
    background: #d4edda;
    color: #155724;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<div class="container">

    <h1>Data Pesanan</h1>

    <a href="dashboard_admin.php" class="back">
        ← Kembali ke Dashboard
    </a>

    <?php if (isset($_GET["hapus"]) && $_GET["hapus"] === "berhasil"): ?>
        <div class="pesan">
            Pesanan berhasil dihapus!
        </div>
    <?php endif; ?>

    <?php if ($pesanAksi !== ""): ?>
        <div class="pesan">
            <?php echo htmlspecialchars($pesanAksi); ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">

    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Menu</th>
            <th>Catatan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Ubah Status</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php $no = 1; ?>

            <?php while ($pesanan = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td><?php echo $no++; ?></td>

                    <td>
                        <?php echo htmlspecialchars($pesanan["nama_pembeli"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($pesanan["menu_dipesan"] ?? "-"); ?>
                    </td>

                    <td>
                       <?php
                            echo !empty($pesanan["catatan"])
                            ? nl2br(htmlspecialchars($pesanan["catatan"]))
                         : "-";
                       ?>
                    </td>

                    <td>
                        Rp <?php echo number_format($pesanan["total"], 0, ",", "."); ?>
                    </td>

                    <td>
                        <span class="status <?php echo htmlspecialchars($pesanan["status"]); ?>">
                            <?php echo ucfirst(htmlspecialchars($pesanan["status"])); ?>
                        </span>
                    </td>

                    <td>
                        <form method="POST">

                            <input
                                type="hidden"
                                name="id_pesanan"
                                value="<?php echo (int)$pesanan["id_pesanan"]; ?>"
                            >

                            <select name="status">
                                <option value="menunggu"
                                    <?php echo $pesanan["status"] === "menunggu" ? "selected" : ""; ?>>
                                    Menunggu
                                </option>

                                <option value="diproses"
                                    <?php echo $pesanan["status"] === "diproses" ? "selected" : ""; ?>>
                                    Diproses
                                </option>

                                <option value="selesai"
                                    <?php echo $pesanan["status"] === "selesai" ? "selected" : ""; ?>>
                                    Selesai
                                </option>

                                <option value="dibatalkan"
                                    <?php echo $pesanan["status"] === "dibatalkan" ? "selected" : ""; ?>>
                                    Dibatalkan
                                </option>
                            </select>

                            <button type="submit" name="update_status">
                                Simpan
                            </button>

                        </form>
                    </td>

                    <td>

                        <?php if ($pesanan["status"] === "selesai"): ?>

                            <form method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">

                                <input
                                    type="hidden"
                                    name="id_pesanan"
                                    value="<?php echo (int)$pesanan["id_pesanan"]; ?>"
                                >

                                <button
                                    type="submit"
                                    name="hapus_pesanan"
                                    class="hapus">
                                    Hapus
                                </button>

                            </form>

                        <?php else: ?>

                            -

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">
                    Belum ada pesanan masuk.
                </td>
            </tr>

        <?php endif; ?>

    </table>

    </div>

</div>

</body>
</html>
