<?php
include "../koneksi.php";

$error = "";

// PROSES CHECKOUT
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $meja = trim($_POST["meja"] ?? "");
    $catatan = trim($_POST["catatan"] ?? "");
    $items = json_decode($_POST["items_json"] ?? "", true);

    if ($nama === "" || $meja === "" || !is_array($items) || count($items) === 0) {
        $error = "Data pesanan tidak lengkap.";
    } else {

        $total = 0;
        $itemsValid = [];

        // Validasi dan hitung total di server
        foreach ($items as $item) {

            $namaMenu = trim($item["nama"] ?? "");
            $harga = (float) ($item["harga"] ?? 0);
            $jumlah = (int) ($item["jumlah"] ?? 0);

            if ($namaMenu === "" || $harga <= 0 || $jumlah <= 0) {
                $error = "Data menu tidak valid.";
                break;
            }

            $subtotal = $harga * $jumlah;
            $total += $subtotal;

            $itemsValid[] = [
                "nama" => $namaMenu,
                "harga" => $harga,
                "jumlah" => $jumlah,
                "subtotal" => $subtotal
            ];
        }

        if ($error === "") {

            // Mulai transaksi database
            mysqli_begin_transaction($conn);

            try {

                // Simpan data utama pesanan
                $queryPesanan = "INSERT INTO pesanan
                    (nama_pembeli, nomor_meja, catatan, total, status)
                    VALUES (?, ?, ?, ?, 'menunggu')";

                $stmtPesanan = mysqli_prepare($conn, $queryPesanan);

                mysqli_stmt_bind_param(
                    $stmtPesanan,
                    "sssd",
                    $nama,
                    $meja,
                    $catatan,
                    $total
                );

                if (!mysqli_stmt_execute($stmtPesanan)) {
                    throw new Exception("Gagal menyimpan pesanan.");
                }

                $id_pesanan = mysqli_insert_id($conn);

                // Simpan setiap menu ke detail_pesanan
                $queryDetail = "INSERT INTO detail_pesanan
                    (id_pesanan, id_menu, nama_menu, harga, jumlah, subtotal)
                    VALUES (?, NULL, ?, ?, ?, ?)";

                $stmtDetail = mysqli_prepare($conn, $queryDetail);

                foreach ($itemsValid as $item) {

                    $namaMenu = $item["nama"];
                    $harga = $item["harga"];
                    $jumlah = $item["jumlah"];
                    $subtotal = $item["subtotal"];

                    mysqli_stmt_bind_param(
                        $stmtDetail,
                        "isdid",
                        $id_pesanan,
                        $namaMenu,
                        $harga,
                        $jumlah,
                        $subtotal
                    );

                    if (!mysqli_stmt_execute($stmtDetail)) {
                        throw new Exception("Gagal menyimpan detail pesanan.");
                    }
                }

                // Semua berhasil, simpan transaksi
                mysqli_commit($conn);

                // Kosongkan keranjang dan pindah ke halaman berhasil
                echo "<script>
                    localStorage.removeItem('keranjang');
                    window.location.href = 'pesanan-berhasil.html';
                </script>";
                exit;

           } catch (Throwable $e) {

               mysqli_rollback($conn);
               $error = "Pesanan gagal disimpan. Silakan coba lagi.";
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
    <title>Checkout - Canteen Go</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffaf5;
            color: #333;
        }

        nav {
            min-height: 70px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 7%;
            border-bottom: 1px solid #f1e8df;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .orange {
            color: #f47721;
        }

        nav ul {
            display: flex;
            align-items: center;
            list-style: none;
            gap: 28px;
        }

        nav a {
            text-decoration: none;
            color: #444;
            font-size: 14px;
            font-weight: 600;
        }

        nav a:hover {
            color: #f47721;
        }

        .page-title {
            text-align: center;
            padding: 40px 20px 15px;
        }

        .page-title h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #777;
            font-size: 14px;
        }

        .container {
            max-width: 650px;
            margin: 25px auto 55px;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(80,50,20,.08);
            border: 1px solid #f4eee8;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 18px;
        }

        .ringkasan {
            background: #fff8f1;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 28px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 14px;
            font-size: 14px;
            line-height: 1.5;
        }

        .item:last-child {
            margin-bottom: 0;
        }

        .item span:last-child {
            font-weight: bold;
            white-space: nowrap;
        }

        .total {
            border-top: 1px dashed #e5cdb8;
            padding-top: 16px;
            margin-top: 18px;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
        }

        .total span:last-child {
            color: #f47721;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid #e5ded7;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        input:focus, textarea:focus {
            border-color: #f47721;
            box-shadow: 0 0 0 3px rgba(244,119,33,.1);
        }

        textarea {
            resize: vertical;
        }

        .button-submit {
            width: 100%;
            padding: 14px;
            background: #f47721;
            color: white;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: .2s;
        }

        .button-submit:hover {
            background: #d96112;
        }

        .kosong {
            color: #777;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }

        .back-link {
            display: inline-block;
            margin-top: 18px;
            color: #f47721;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .error {
            background: #ffe5e5;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        footer {
            background: #34271f;
            color: white;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            nav {
                padding: 0 4%;
            }

            nav ul {
                gap: 13px;
            }

            nav a {
                font-size: 12px;
            }

            .container {
                width: 92%;
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">
            🍴 <span class="orange">Canteen</span> Go
        </div>

        <ul>
            <li><a href="index.html">Beranda</a></li>
            <li><a href="menu.html">Menu</a></li>
            <li><a href="bantuan.html">Bantuan</a></li>
            <li><a href="keranjang.html">🛒</a></li>
        </ul>
    </nav>

    <section class="page-title">
        <h1>Checkout Pesanan</h1>
        <p>Periksa pesananmu dan lengkapi data pembelian.</p>
    </section>

    <div class="container">

        <h3 class="section-title">Ringkasan Pesanan</h3>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="ringkasan">
            <div id="daftarPesanan"></div>

            <div class="total">
                <span>Total Pembayaran</span>
                <span id="totalHarga">Rp0</span>
            </div>
        </div>

        <h3 class="section-title">Data Pembeli</h3>

        <form id="formCheckout" method="POST">

            <input type="hidden" name="items_json" id="itemsJson">

            <label for="nama">Nama Pembeli</label>
            <input
                type="text"
                name="nama"
                id="nama"
                placeholder="Masukkan nama kamu"
                required
            >

            <label for="meja">Nomor Meja</label>
            <input
                type="text"
                name="meja"
                id="meja"
                placeholder="Contoh: 2"
                required
            >

            <label for="catatan">Catatan Pesanan</label>
            <textarea
                name="catatan"
                id="catatan"
                rows="4"
                placeholder="Contoh: Tidak pakai sambal (opsional)"
            ></textarea>

            <button type="submit" class="button-submit">
                Pesan Sekarang
            </button>

        </form>

        <a href="menu.html" class="back-link">← Kembali ke Menu</a>

    </div>

    <footer>
        © 2026 Canteen Go. Pesan makanan jadi lebih mudah!
    </footer>

    <script>
        let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];
        let total = 0;

        function tampilkanPesanan() {
            const daftar = document.getElementById("daftarPesanan");
            const totalElement = document.getElementById("totalHarga");
            const form = document.getElementById("formCheckout");

            daftar.innerHTML = "";
            total = 0;

            if (keranjang.length === 0) {
                daftar.innerHTML =
                    '<div class="kosong">Keranjang masih kosong. Silakan pilih menu terlebih dahulu.</div>';

                totalElement.textContent = "Rp0";
                form.style.display = "none";
                return;
            }

            keranjang.forEach(item => {
                let subtotal = Number(item.harga) * Number(item.jumlah);
                total += subtotal;

                daftar.innerHTML += `
                    <div class="item">
                        <span>${item.nama} (${item.jumlah}x)</span>
                        <span>Rp${subtotal.toLocaleString("id-ID")}</span>
                    </div>
                `;
            });

            totalElement.textContent = "Rp" + total.toLocaleString("id-ID");
        }

        tampilkanPesanan();

        document.getElementById("formCheckout").addEventListener("submit", function(event) {

            if (keranjang.length === 0) {
                event.preventDefault();
                alert("Keranjang masih kosong!");
                return;
            }

            // Kirim isi keranjang ke PHP
            document.getElementById("itemsJson").value =
                JSON.stringify(keranjang);

            // Simpan ringkasan untuk halaman berhasil
            const pesanan = {
                nama: document.getElementById("nama").value,
                meja: document.getElementById("meja").value,
                catatan: document.getElementById("catatan").value,
                items: keranjang,
                total: total
            };

            localStorage.setItem(
                "pesananTerakhir",
                JSON.stringify(pesanan)
            );

            // Form dikirim ke PHP
        });
    </script>

</body>
</html>
