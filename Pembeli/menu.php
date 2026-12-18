<?php
include "../koneksi.php";

$queryMenu = "SELECT * FROM menu WHERE status = 'tersedia' ORDER BY id_menu DESC";
$resultMenu = mysqli_query($conn, $queryMenu);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Canteen Go</title>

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
            transition: .2s;
        }

        nav a:hover,
        nav a.active {
            color: #f47721;
        }

        .cart-link {
            font-size: 20px;
        }

        .hero {
            text-align: center;
            padding: 55px 20px 35px;
        }

        .hero small {
            color: #f47721;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .hero h1 {
            font-size: 34px;
            margin: 12px 0;
        }

        .hero p {
            color: #777;
            font-size: 15px;
        }

        .line {
            width: 55px;
            height: 4px;
            background: #f47721;
            margin: 15px auto;
            border-radius: 10px;
        }


        .menu-container {
            width: 86%;
            max-width: 1100px;
            margin: 10px auto 60px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 14px;
            box-shadow: 0 5px 18px rgba(80,50,20,.08);
            transition: .25s;
            border: 1px solid #f4eee8;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(80,50,20,.13);
        }

        .food-image {
            width: 100%;
            height: 175px;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 15px;
            background: #f5eee7;
        }

        .food-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .3s;
        }

        .card:hover .food-image img {
            transform: scale(1.04);
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .price {
            color: #f47721;
            font-size: 15px;
            font-weight: bold;
        }

        .add-button {
            background: #f47721;
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        .add-button:hover {
            background: #d96112;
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

            .menu-container {
                grid-template-columns: repeat(2, 1fr);
                width: 92%;
                gap: 15px;
            }

            .food-image {
                height: 140px;
            }
        }

        @media (max-width: 450px) {
            .menu-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 28px;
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
            <li><a href="menu.php" class="active">Menu</a></li>
            <li><a href="bantuan.html">Bantuan</a></li>
            <li><a href="keranjang.html" class="cart-link">🛒</a></li>
        </ul>
    </nav>

    <section class="hero">
        <small>MAKAN ENAK, PESAN MUDAH</small>
        <h1>Menu Kantin</h1>
        <div class="line"></div>
        <p>Pilih makanan dan minuman favoritmu hari ini!</p>
    </section>



    
<div class="menu-container">

    <?php if (mysqli_num_rows($resultMenu) > 0): ?>

        <?php while ($menu = mysqli_fetch_assoc($resultMenu)): ?>

            <?php
            $gambar = !empty($menu["gambar"])
                ? "../images/" . rawurlencode(basename($menu["gambar"]))
                : "";
            ?>

            <div class="card">

                <div class="food-image">
                    <?php if ($gambar): ?>
                        <img
                            src="<?php echo htmlspecialchars($gambar); ?>"
                            alt="<?php echo htmlspecialchars($menu["nama_menu"]); ?>"
                        >
                    <?php else: ?>
                        <div>Gambar belum tersedia</div>
                    <?php endif; ?>
                </div>

                <h3>
                    <?php echo htmlspecialchars($menu["nama_menu"]); ?>
                </h3>

                <div class="card-bottom">

                    <p class="price">
                        Rp <?php echo number_format($menu["harga"], 0, ",", "."); ?>
                    </p>

                    <button
                        class="add-button"
                        onclick="tambahKeranjang(
                            <?php echo htmlspecialchars(json_encode($menu["nama_menu"]), ENT_QUOTES, 'UTF-8'); ?>,
                            <?php echo (int)$menu["harga"]; ?>
                        )"
                    >
                        + Tambah
                    </button>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>Belum ada menu tersedia.</p>

    <?php endif; ?>

</div>


    <footer>
        © 2026 Canteen Go. Pesan makanan jadi lebih mudah!
    </footer>

    <script>
        function tambahKeranjang(nama, harga) {
            let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

            let itemAda = keranjang.find(item => item.nama === nama);

            if (itemAda) {
                itemAda.jumlah++;
            } else {
                keranjang.push({
                    nama: nama,
                    harga: harga,
                    jumlah: 1
                });
            }

            localStorage.setItem("keranjang", JSON.stringify(keranjang));

            alert(nama + " berhasil ditambahkan ke keranjang!");
        }
    </script>

</body>
</html>
